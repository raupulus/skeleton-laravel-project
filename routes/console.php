<?php

use Illuminate\Support\Facades\Schedule;

// Tareas programadas de mantenimiento, descubrimiento SEO y poda en producción
Schedule::command('sitemap:generate')->dailyAt('03:00')->withoutOverlapping();
Schedule::command('llms:generate')->dailyAt('03:15')->withoutOverlapping();
Schedule::command('model:prune')->dailyAt('03:30')->withoutOverlapping();
Schedule::command('sanctum:prune-expired', ['--hours=24'])->dailyAt('04:00')->withoutOverlapping();
Schedule::command('files:prune-orphans', ['--hours=24'])->dailyAt('04:15')->withoutOverlapping();
