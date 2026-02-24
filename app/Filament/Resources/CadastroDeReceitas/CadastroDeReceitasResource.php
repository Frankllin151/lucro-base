<?php

namespace App\Filament\Resources\CadastroDeReceitas;

use App\Filament\Resources\CadastroDeReceitas\Pages\ManageCadastroDeReceitas;
use App\Models\CadastroDeReceitas;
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
use Filament\Support\RawJs;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CadastroDeReceitasResource extends Resource
{
    protected static ?string $model = CadastroDeReceitas::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowTrendingUp;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nome')
                    ->required(),
                TextInput::make('descricao'),
                Select::make('categoria_id')
                ->label("Categoria")
                ->options(function (){
                    return \App\Models\Categoria::all()->pluck("nome", "id");
                })->required(),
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
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('nome')
                    ->searchable(),
                TextColumn::make('descricao')
                ->limit(15)
                ->label("Descrição"),
                TextColumn::make('categoria.nome')
                ->label("Categoria")
                ->badge(),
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
                    ,
                TextColumn::make('status')
                    ->badge()
                  
                    ,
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
            'index' => ManageCadastroDeReceitas::route('/'),
        ];
    }
}
