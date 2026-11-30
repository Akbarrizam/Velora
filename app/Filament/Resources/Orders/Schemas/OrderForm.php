<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('order_number')
                    ->label('Nomor Pesanan')
                    ->disabled()
                    ->dehydrated(false),

                Select::make('status')
                    ->label('Status Pesanan')
                    ->options([
                        'pending' => 'Menunggu Pembayaran',
                        'processing' => 'Diproses / Dikemas',
                        'shipped' => 'Dalam Pengiriman',
                        'delivered' => 'Terkirim / Selesai',
                        'cancelled' => 'Dibatalkan',
                    ])
                    ->required(),

                Select::make('payment_status')
                    ->label('Status Pembayaran')
                    ->options([
                        'unpaid' => 'Belum Lunas',
                        'paid' => 'Lunas',
                        'refunded' => 'Refund / Dikembalikan',
                    ])
                    ->required(),

                TextInput::make('tracking_number')
                    ->label('Nomor Resi Pengiriman')
                    ->placeholder('Contoh: VEL-JNE-12345678')
                    ->helperText('Nomor resi ini dapat dilacak langsung oleh pelanggan di halaman pelacakan pesanan.'),

                TextInput::make('customer_name')
                    ->label('Nama Pelanggan')
                    ->disabled()
                    ->dehydrated(false),

                TextInput::make('customer_email')
                    ->label('Email Pelanggan')
                    ->disabled()
                    ->dehydrated(false),

                TextInput::make('customer_phone')
                    ->label('No. Telepon / WhatsApp')
                    ->disabled()
                    ->dehydrated(false),

                TextInput::make('shipping_city')
                    ->label('Kota Tujuan')
                    ->disabled()
                    ->dehydrated(false),

                TextInput::make('shipping_method')
                    ->label('Metode Pengiriman')
                    ->disabled()
                    ->dehydrated(false),

                TextInput::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->disabled()
                    ->dehydrated(false),

                TextInput::make('total_amount')
                    ->label('Total Pesanan')
                    ->prefix('Rp')
                    ->numeric()
                    ->disabled()
                    ->dehydrated(false),

                Textarea::make('shipping_address')
                    ->label('Alamat Lengkap Pengiriman')
                    ->disabled()
                    ->dehydrated(false)
                    ->columnSpanFull(),

                Textarea::make('notes')
                    ->label('Catatan dari Pelanggan')
                    ->disabled()
                    ->dehydrated(false)
                    ->columnSpanFull(),
            ]);
    }
}
