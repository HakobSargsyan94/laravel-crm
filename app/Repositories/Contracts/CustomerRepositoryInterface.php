<?php

namespace App\Repositories\Contracts;

use App\Models\Customer;

interface CustomerRepositoryInterface
{
    public function findByContact(string $email, string $phone): ?Customer;

    public function create(array $data): Customer;

    public function update(Customer $customer, array $data): Customer;
}
