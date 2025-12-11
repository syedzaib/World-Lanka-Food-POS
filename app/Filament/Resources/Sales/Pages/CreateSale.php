<?php

namespace App\Filament\Resources\Sales\Pages;

use App\Filament\Resources\Sales\SaleResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class CreateSale extends CreateRecord
{
    protected static string $resource = SaleResource::class;

    /**
     * Validate the form data before creating the sale record.
     */
    protected function beforeCreate(): void
    {
        $data = $this->form->getState();

        // Validate required fields
        if (empty($data['type'])) {
            Notification::make()
                ->title('Validation Error')
                ->body('Sale type is required.')
                ->danger()
                ->send();
            throw new \Exception('Sale type is required.');
        }

        if (empty($data['payment_method'])) {
            Notification::make()
                ->title('Validation Error')
                ->body('Payment method is required.')
                ->danger()
                ->send();
            throw new \Exception('Payment method is required.');
        }

        if (empty($data['items']) || !is_array($data['items']) || count($data['items']) === 0) {
            Notification::make()
                ->title('Validation Error')
                ->body('At least one item must be added to the sale.')
                ->danger()
                ->send();
            throw new \Exception('At least one item is required.');
        }

        // Validate each item and calculate total
        $total = 0;
        foreach ($data['items'] as $index => $item) {
            if (empty($item['product_id'])) {
                Notification::make()
                    ->title('Validation Error')
                    ->body("Item " . ($index + 1) . ": Product is required.")
                    ->danger()
                    ->send();
                throw new \Exception("Item " . ($index + 1) . ": Product is required.");
            }
            if (empty($item['qty']) || $item['qty'] <= 0) {
                Notification::make()
                    ->title('Validation Error')
                    ->body("Item " . ($index + 1) . ": Quantity must be greater than 0.")
                    ->danger()
                    ->send();
                throw new \Exception("Item " . ($index + 1) . ": Quantity must be greater than 0.");
            }
            if (empty($item['price']) || $item['price'] <= 0) {
                Notification::make()
                    ->title('Validation Error')
                    ->body("Item " . ($index + 1) . ": Price must be greater than 0.")
                    ->danger()
                    ->send();
                throw new \Exception("Item " . ($index + 1) . ": Price must be greater than 0.");
            }
            // Add to total
            $total += $item['qty'] * $item['price'];
        }

        // Validate credit_name when Wholesale + Credit
        if ($data['type'] === 'wholesale' && $data['payment_method'] === 'credit') {
            if (empty($data['credit_name'])) {
                Notification::make()
                    ->title('Validation Error')
                    ->body('Customer/Company name is required for credit sales.')
                    ->danger()
                    ->send();
                throw new \Exception('Customer/Company name is required for credit sales.');
            }
        }
    }

    /**
     * Process the form data before creating the model.
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Calculate total from items
        $total = 0;
        if (!empty($data['items']) && is_array($data['items'])) {
            foreach ($data['items'] as $item) {
                $total += ($item['qty'] ?? 0) * ($item['price'] ?? 0);
            }
        }
        $data['total'] = $total;
        
        // Set created_by to authenticated user
        $data['created_by'] = Auth::id();
        $data['user_id'] = Auth::id();

        return $data;
    }
}
