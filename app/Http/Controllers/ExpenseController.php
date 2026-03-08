<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\ExpenseCalculator;

class ExpenseController extends Controller
{

    private $file = 'expenses/month.json';

    private function getData()
    {
        if (!Storage::exists($this->file)) {

            $default = [
                "users" => [
                    ["name" => "Zahid", "meat" => true],
                    ["name" => "Azam", "meat" => true],
                    ["name" => "Junaid", "meat" => true],
                    ["name" => "Amir", "meat" => true],
                    ["name" => "Abid", "meat" => true],
                    ["name" => "Chacha", "meat" => false]
                ],
                "expenses" => []
            ];

            Storage::put($this->file, json_encode($default, JSON_PRETTY_PRINT));

            return $default;
        }


        $data = json_decode(Storage::get($this->file), true);

        return $data ?? ["users" => [], "expenses" => []];
    }

    private function saveData($data)
    {
        Storage::put($this->file, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function index()
    {
        $data = $this->getData();

        return view('home', ['data' => $data]);
    }

    public function store(Request $request)
    {
        $data = $this->getData();

        $data['expenses'][] = [
            'user' => $request->user,
            'type' => $request->type,
            'amount' => (float)$request->amount
        ];

        $this->saveData($data);

        return redirect('/');
    }

    public function calculate()
    {
        $data = $this->getData();

        $calculator = new ExpenseCalculator();

        $result = $calculator->calculate($data);

        return view('result', $result);
    }

    public function reset()
    {
        $data = $this->getData();
        $data['expenses'] = [];
        $this->saveData($data);

        return redirect('/');
    }

    public function deleteExpense($index)
    {
        $data = $this->getData();

        if (isset($data['expenses'][$index])) {
            // Remove the expense
            array_splice($data['expenses'], $index, 1);
            $this->saveData($data);
        }

        return redirect('/');
    }
}
