<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // $hotelData = Hotel::all();
        // return view('hotels.index', compact('hotelData'));

        $query = Hotel::query();
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }
        $hotelData = $query->get();

        return view('hotels.index', compact('hotelData'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('hotels.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'address' => 'required',
            'option' => 'required',

        ]);

        Hotel::create($validate);
        return redirect()->route('hotels.index')->with('success', 'Hotel Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Hotel $hotel)
    {
        return view('hotels.show', compact('hotel'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Hotel $hotel)
    {
        return view('hotels.edit', compact('hotel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Hotel $hotel)
    {
        $validate = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'address' => 'required',
            'option' => 'required',
            'hotel_status' => 'required'
        ]);

        $hotel->update($validate);
        return redirect()->route('hotels.index')->with('success', 'Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy(Hotel $hotel)
    {
        $hotel->delete();
        return redirect()->route('hotels.index')->with('success', 'Hotel Deleted Successfully');
    }

    // HotelController.php ထဲမှာ အောက်ဆုံးနား သို့မဟုတ် ကြိုက်တဲ့နေရာမှာ ထည့်ပေးပါ

    public function complete($id)
    {
        $hotel = Hotel::findOrFail($id);
        $hotel->update([
            'hotel_status' => 'confirm'
        ]);

        return redirect()->route('hotels.index')->with('success', 'Hotel Status Confirmed Successfully');
    }
}
