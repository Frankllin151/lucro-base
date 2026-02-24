<?php

namespace App\Filament\Resources\CadastroDeDespesas;

use App\Filament\Resources\CadastroDeDespesas\Pages\ManageCadastroDeDespesas;
use App\Models\CadastroDeDespesas;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Support\RawJs;


class CadastroDeDespesasResource extends Resource
{
    protected static ?string $model = CadastroDeDespesas::class;

    
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowTrendingDown;

    protected static ?string $recordTitleAttribute = 'nome';
    

    
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nome')
                    ->required(),
                TextInput::make('descricao')
                ->label("Descrição")
                    ->required(),
                Select::make("categoria_id")
                    ->label("Categoria")
                ->options(function (){
                    return \App\Models\Categoria::all()->pluck("nome", "id");
                })
                    ->required(),
                TextInput::make('valor')
                ->required()
                    ->prefix("R$")
                    ->mask(RawJs::make('$money($input, "," , ".)'))
                    ->dehydrateStateUsing(function ($state){
                        if($state === null || $state === ''){
                            return null ;
                        } 
                        // Antes : 1,300.00
                        // Agora : 1.300,00
                        // Preciso seja: 1300,00
                        $normalized = str_replace("." , "" , $state);
                        $normalized = str_replace("," , "." , $normalized);
                        return (int) round((float) $normalized * 100);
                    })
                    ->formatStateUsing(function ($state){
                         if($state === null || $state === ''){
                            return null ;
                        } 

                        return number_format($state / 100, 2, ",", ".");

                    }),
                DatePicker::make('data')
                    ->required(),
                Select::make('status')
                    ->required()
                    ->options([
                        'pendente' => 'Pendente',
                        'pago' => 'Pago',
                        'Cancelado' => 'Cancelado'
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nome')
            ->columns([
                TextColumn::make('nome')
                    ->searchable(),
                TextColumn::make('descricao')
                ->label("Descrição")
                    ->searchable()->limit(15),
                // show the related category name rather than the raw ID
                TextColumn::make('categoria.nome')
                    ->label("Categoria")
                    ->badge()
                ,
                TextColumn::make('valor')
                    ->label("Valor")
                    ->formatStateUsing(function ($state){
                         if($state === null || $state === ''){
                            return null ;
                        } 

                        return number_format($state / 100, 2, ",", ".");

                    }),
                TextColumn::make('data')
                    ->date()
                    ->sortable(),
                TextColumn::make('status')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCadastroDeDespesas::route('/'),
        ];
    }

  
}
