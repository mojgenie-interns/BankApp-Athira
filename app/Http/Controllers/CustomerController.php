<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customers;
use App\Models\Account;

class CustomerController extends Controller

{
    public function index()
    {
        $customers = Customers::all();
        return view('customers.index', compact('customers'));
    }




    public function show(Customers $customer)
    {
        $accounts = $customer->accounts;
        $transactions = $customer->accounts->flatMap->transactions;

        return view('customers.show', compact('customer', 'accounts', 'transactions'));
    }
    public function create()
    {
        return view('customers.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers',
            'username' => 'required|string|max:255|unique:customers',
            'password' => 'required|string|min:8|confirmed',
        ]);


        Customers::create($validated);

        return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
    }
    public function edit(Customers $customer)
    {
        return view('customers.edit', compact('customer'));
    }
    public function update(Request $request, Customers $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers,email,' . $customer->id,
            'username' => 'required|string|max:255|unique:customers,username,' . $customer->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        redirect()->route('customers.show', $customer)->with('success', 'Customer updated successfully.');
    }

    public function withdraw(Request $request, Account $account)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        if ($account->balance < $request->amount) {
            return redirect()->back()->withErrors(['amount' => 'Insufficient funds for this withdrawal.']);
        }

        $account->balance -= $request->amount;
        $account->save();


        $account->transactions()->create([
            'type' => 'withdrawal',
            'amount' => $request->amount,
            'description' => 'Withdrawal of ' . $request->amount,
        ]);

        return redirect()->route('accounts.show', $account)->with('success', 'Withdrawal successfuly.');
    }

    public function transfer(Request $request, Account $account)
    {

        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'to_account_id' => 'required|exists:accounts,id',
        ]);
        if ($account->balance < $request->amount) {
            return redirect()->back()->withErrors(['amount' => 'Insufficient funds for this transfer.']);
        }
    }
    public function destroy(Customers $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }

    public function deposit(Request $request, Account $account)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        $account->balance += $request->amount;
        $account->save();


        $account->transactions()->create([
            'type' => 'deposit',
            'amount' => $request->amount,
            'description' => 'Deposit of ' . $request->amount,
        ]);

        return redirect()->route('accounts.show', $account)->with('success', 'Deposit successful.');
    }
}
