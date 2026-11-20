<?php

declare(strict_types=1);

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Closure;
use Illuminate\Support\Facades\File;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\Table\TableExtension;
use League\CommonMark\MarkdownConverter;
use RuntimeException;

/**
 * Servicio para compilar los manuales Markdown ubicados en docs/manual/
 * en documentos PDF corporativos por rol.
 */
class ManualPdfService
{
    /**
     * Títulos descriptivos para cada subdirectorio de manual.
     *
     * @var array<string, string>
     */
    private const ROLE_TITLES = [
        'admin' => 'Manual del Administrador',
        'user_backend' => 'Manual del Panel de Usuario',
        'user' => 'Manual del Usuario',
    ];

    /**
     * Genera los PDFs de todos los subdirectorios de manuales disponibles.
     *
     * @param  (Closure(string, string): void)|null  $onEvent  Callback opcional de progreso (tipo, mensaje)
     * @return list<string> Rutas absolutas de los archivos PDF generados
     */
    public function generateAll(?string $basePath = null, ?Closure $onEvent = null): array
    {
        $manualBasePath = $basePath ?: base_path('docs/manual');

        if (! File::isDirectory($manualBasePath)) {
            throw new RuntimeException('No se encontró el directorio docs/manual/.');
        }

        $directories = collect(File::directories($manualBasePath))->sort()->values();
        if ($directories->isEmpty()) {
            throw new RuntimeException('No se encontraron subdirectorios en docs/manual/.');
        }

        $converter = $this->createMarkdownConverter();
        $generatedFiles = [];

        foreach ($directories as $directory) {
            $dirName = basename($directory);
            $title = self::ROLE_TITLES[$dirName] ?? ucfirst(str_replace('_', ' ', $dirName));

            if ($onEvent) {
                $onEvent('section', "{$title} ({$dirName})");
            }

            $markdownFiles = collect(File::files($directory))
                ->filter(static fn ($file): bool => $file->getExtension() === 'md')
                ->sortBy(static fn ($file): string => $file->getFilename())
                ->values();

            if ($markdownFiles->isEmpty()) {
                if ($onEvent) {
                    $onEvent('warn', "No se encontraron archivos .md en {$dirName}/");
                }

                continue;
            }

            $sectionsHtml = [];
            foreach ($markdownFiles as $file) {
                if ($onEvent) {
                    $onEvent('file', $file->getFilename());
                }

                $sectionsHtml[] = $converter->convert(File::get($file->getPathname()))->getContent();
            }

            $fullHtml = $this->buildDocumentHtml($title, $sectionsHtml);
            $pdfPath = $manualBasePath.'/'.$dirName.'.pdf';

            $pdf = Pdf::loadHTML($fullHtml)
                ->setPaper('a4', 'portrait')
                ->setOption('isHtml5ParserEnabled', true)
                ->setOption('isRemoteEnabled', false)
                ->setOption('defaultFont', 'DejaVu Sans')
                ->setOption('dpi', 150)
                ->setOption('margin-top', 20)
                ->setOption('margin-bottom', 20);

            $pdf->save($pdfPath);
            $generatedFiles[] = $pdfPath;

            if ($onEvent) {
                $onEvent('generated', "docs/manual/{$dirName}.pdf ({$markdownFiles->count()} archivos)");
            }
        }

        return $generatedFiles;
    }

    /**
     * Crea el conversor Markdown con soporte de tablas y sanitización de enlaces.
     */
    private function createMarkdownConverter(): MarkdownConverter
    {
        $environment = new Environment([
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
        $environment->addExtension(new CommonMarkCoreExtension);
        $environment->addExtension(new TableExtension);

        return new MarkdownConverter($environment);
    }

    /**
     * Construye el HTML completo del documento PDF con portada, estilos y pie.
     *
     * @param  array<int, string>  $sectionsHtml
     */
    private function buildDocumentHtml(string $title, array $sectionsHtml): string
    {
        $date = now()->format('d/m/Y');
        $appName = (string) config('app.name', 'Skeleton Laravel Project');
        $contentHtml = implode("\n<div class=\"section-separator\"></div>\n", $sectionsHtml);

        return <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif; font-size: 11pt; line-height: 1.6; color: #1a1a2e; background-color: #ffffff; }
        .cover-page { page-break-after: always; text-align: center; padding-top: 200px; }
        .cover-page .app-name { font-size: 14pt; color: #6366f1; text-transform: uppercase; letter-spacing: 3px; margin-bottom: 30px; }
        .cover-page .title { font-size: 28pt; font-weight: bold; color: #1e1b4b; margin-bottom: 20px; line-height: 1.3; }
        .cover-page .subtitle { font-size: 13pt; color: #64748b; margin-bottom: 60px; }
        .cover-page .divider { width: 120px; height: 4px; background-color: #6366f1; margin: 0 auto 40px auto; }
        .cover-page .date { font-size: 11pt; color: #94a3b8; }
        .section-separator { page-break-before: always; margin: 0; padding: 0; }
        h1 { font-size: 22pt; font-weight: bold; color: #1e1b4b; margin-top: 10px; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 3px solid #6366f1; }
        h2 { font-size: 16pt; font-weight: bold; color: #312e81; margin-top: 35px; margin-bottom: 15px; padding-bottom: 8px; border-bottom: 1px solid #c7d2fe; }
        h3 { font-size: 13pt; font-weight: bold; color: #4338ca; margin-top: 28px; margin-bottom: 12px; }
        h4 { font-size: 11pt; font-weight: bold; color: #4f46e5; margin-top: 22px; margin-bottom: 10px; }
        p { margin-bottom: 14px; text-align: justify; }
        ul, ol { margin-bottom: 16px; padding-left: 28px; }
        li { margin-bottom: 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; margin-bottom: 24px; font-size: 10pt; }
        thead tr { background-color: #4338ca; color: #ffffff; }
        th { padding: 10px 12px; text-align: left; font-weight: bold; font-size: 9.5pt; }
        td { padding: 9px 12px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        tbody tr:nth-child(even) { background-color: #f8fafc; }
        code { background-color: #f1f5f9; color: #be185d; padding: 2px 6px; border-radius: 3px; font-family: 'DejaVu Sans Mono', 'Courier New', monospace; font-size: 9.5pt; }
        pre { background-color: #1e293b; color: #e2e8f0; padding: 16px 20px; border-radius: 6px; margin-top: 10px; margin-bottom: 20px; overflow-x: auto; font-size: 9pt; line-height: 1.5; }
        pre code { background-color: transparent; color: #e2e8f0; padding: 0; font-size: 9pt; }
        blockquote { border-left: 4px solid #6366f1; background-color: #eef2ff; padding: 14px 18px; margin: 16px 0 20px 0; font-size: 10.5pt; color: #3730a3; }
        blockquote p { margin-bottom: 6px; }
        blockquote p:last-child { margin-bottom: 0; }
        hr { border: none; border-top: 1px solid #cbd5e1; margin: 30px 0; }
        strong { font-weight: bold; color: #1e1b4b; }
        em { font-style: italic; color: #475569; }
        a { color: #4f46e5; text-decoration: underline; }
        .document-footer { margin-top: 60px; padding-top: 20px; border-top: 2px solid #e2e8f0; text-align: center; font-size: 9pt; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="cover-page">
        <div class="app-name">{$appName}</div>
        <div class="divider"></div>
        <div class="title">{$title}</div>
        <div class="subtitle">Documentación completa de uso de la plataforma</div>
        <div class="date">Generado el {$date}</div>
    </div>
    {$contentHtml}
    <div class="document-footer">
        {$appName} — {$title} — Generado el {$date}
    </div>
</body>
</html>
HTML;
    }
}
