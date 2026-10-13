<?php

namespace App\Filament\Resources\ActivityLogs\Tables;

use App\Models\ActivityLog;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ActivityLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('user'))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label(__('admin.activity.time'))
                    ->dateTime('d M Y H:i')
                    ->description(fn (ActivityLog $record): string => $record->created_at->diffForHumans())
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label(__('admin.activity.user'))
                    ->placeholder(__('admin.widgets.system'))
                    ->searchable(),

                TextColumn::make('action')
                    ->label(__('admin.activity.action'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ActivityLog::actionLabel($state))
                    ->color(fn (string $state): string => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('model_type')
                    ->label(__('admin.activity.model'))
                    ->formatStateUsing(fn (string $state): string => ActivityLog::modelLabel($state)),

                TextColumn::make('details')
                    ->label(__('admin.activity.details'))
                    ->placeholder('-')
                    ->searchable()
                    ->wrap(),
            ])
            ->filters([
                SelectFilter::make('action')
                    ->label(__('admin.activity.action'))
                    ->options([
                        'created' => ActivityLog::actionLabel('created'),
                        'updated' => ActivityLog::actionLabel('updated'),
                        'deleted' => ActivityLog::actionLabel('deleted'),
                    ]),

                SelectFilter::make('model_type')
                    ->label(__('admin.activity.model'))
                    ->options(fn (): array => ActivityLog::query()
                        ->distinct()
                        ->orderBy('model_type')
                        ->pluck('model_type', 'model_type')
                        ->map(fn (string $type): string => ActivityLog::modelLabel($type))
                        ->all()),
            ]);
    }
}
