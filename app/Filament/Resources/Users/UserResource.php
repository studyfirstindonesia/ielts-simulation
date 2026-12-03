<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\Schemas\UserForm;
use App\Filament\Resources\Users\Tables\UsersTable;
use App\Models\User;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use UnitEnum;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Pengguna';

    protected static ?string $navigationLabel = 'Pengguna';

    protected static ?string $recordTitleAttribute = 'name';

    public static function getAuthorizationResponse(string|UnitEnum $action, ?Model $record = null): Response
    {
        if (Filament::auth()->user()?->role !== 'super_admin') {
            return Response::deny();
        }

        if ($action === 'delete' && $record instanceof User) {
            if ($record->role === 'super_admin') {
                return Response::deny('Akun superadmin tidak dapat dihapus.');
            }

            foreach (['orders' => 'user_id', 'user_packages' => 'user_id', 'attempts' => 'user_id', 'vouchers' => 'redeemed_by', 'evaluations' => 'evaluator_id', 'audit_logs' => 'user_id'] as $table => $column) {
                if (DB::table($table)->where($column, $record->getKey())->exists()) {
                    return Response::deny('Akun dengan riwayat transaksi, ujian, atau audit tidak dapat dihapus.');
                }
            }
        }

        return parent::getAuthorizationResponse($action, $record);
    }

    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
