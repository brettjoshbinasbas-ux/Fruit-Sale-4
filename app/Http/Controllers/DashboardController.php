<?php

namespace App\Http\Controllers;

use App\Models\Fruit;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // count
        $citrusCount = Fruit::categoryIs(Fruit::CATEGORY_CITRUS)->count();
        $berryCount = Fruit::categoryIs(Fruit::CATEGORY_BERRY)->count();

        $availableCount = Fruit::categoryIs(Fruit::AVAILABILITY_AVAILABLE)->count();
        $unavailableCount = Fruit::categoryIs(Fruit::AVAILABILITY_UNAVAILABLE)->count();

        $fruitCount = Fruit::count();

        // list tables
        $citrusList = Fruit::categoryIs(Fruit::CATEGORY_CITRUS)->latest()->get();
        $berryList = Fruit::categoryIs(Fruit::CATEGORY_BERRY)->latest()->get();

        $availableList = Fruit::categoryIs(Fruit::AVAILABILITY_AVAILABLE)->latest()->get();
        $unavailableList = Fruit::categoryIs(Fruit::AVAILABILITY_UNAVAILABLE)->latest()->get();

        $fruitList = Fruit::latest()->get();

        return view('dashboard',compact(
            'citrusCount',
            'berryCount',
            'availableCount',
            'unavailableCount',
            'fruitCount',

            'citrusList',
            'berryList',
            'availableList',
            'unavailableList',
            'fruitList',
        ));
    }

    public function report()
    {
        // count
        $citrusCount = Fruit::categoryIs(Fruit::CATEGORY_CITRUS)->count();
        $berryCount = Fruit::categoryIs(Fruit::CATEGORY_BERRY)->count();

        $availableCount = Fruit::categoryIs(Fruit::AVAILABILITY_AVAILABLE)->count();
        $unavailableCount = Fruit::categoryIs(Fruit::AVAILABILITY_UNAVAILABLE)->count();

        $fruitCount = Fruit::count();

        // list tables
        $citrusList = Fruit::categoryIs(Fruit::CATEGORY_CITRUS)->latest()->get();
        $berryList = Fruit::categoryIs(Fruit::CATEGORY_BERRY)->latest()->get();

        $availableList = Fruit::categoryIs(Fruit::AVAILABILITY_AVAILABLE)->latest()->get();
        $unavailableList = Fruit::categoryIs(Fruit::AVAILABILITY_UNAVAILABLE)->latest()->get();

        $fruitList = Fruit::latest()->get();

        return view('reports.report',compact(
            'citrusCount',
            'berryCount',
            'availableCount',
            'unavailableCount',
            'fruitCount',

            'citrusList',
            'berryList',
            'availableList',
            'unavailableList',
            'fruitList',
        ));
    }

    public function exportPdf()
    {
        // count
        $citrusCount = Fruit::categoryIs(Fruit::CATEGORY_CITRUS)->count();
        $berryCount = Fruit::categoryIs(Fruit::CATEGORY_BERRY)->count();

        $availableCount = Fruit::categoryIs(Fruit::AVAILABILITY_AVAILABLE)->count();
        $unavailableCount = Fruit::categoryIs(Fruit::AVAILABILITY_UNAVAILABLE)->count();

        $fruitCount = Fruit::count();

        // list tables
        $citrusList = Fruit::categoryIs(Fruit::CATEGORY_CITRUS)->latest()->get();
        $berryList = Fruit::categoryIs(Fruit::CATEGORY_BERRY)->latest()->get();

        $availableList = Fruit::categoryIs(Fruit::AVAILABILITY_AVAILABLE)->latest()->get();
        $unavailableList = Fruit::categoryIs(Fruit::AVAILABILITY_UNAVAILABLE)->latest()->get();

        $fruitList = Fruit::latest()->get();

        $data = compact(
            'citrusCount',
            'berryCount',
            'availableCount',
            'unavailableCount',
            'fruitCount',

            'citrusList',
            'berryList',
            'availableList',
            'unavailableList',
            'fruitList',
        );

        $pdf = Pdf::loadView('reports.exportPdf', $data);
        return $pdf->stream('fruits_report.pdf');
    }

    public function exportCsv()
    {
        $filename = "fruits_report.csv";

        $fruits = Fruit::all();

        $handle = fopen('php://temp','w+');

        // headers
        fputcsv($handle, [
            'Fruit Name',
            'Category',
            'Price Per Kilogram',
            'Stock Quantity',
            'Description',
            'Availability',
        ]);

        // rows
        foreach($fruits as $fruit){
            fputcsv($handle, [
            $fruit->fruit_name,
            $fruit->category,
            $fruit->price_per_kilogram,
            $fruit->stock_quantity,
            $fruit->description,
            $fruit->availability,
        ]);
        }

        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return response($content, 200)->header('Content-Type', 'text/csv')->header('Content-Disposition', "attachment; filename=$filename");
    }
}
