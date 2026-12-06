<?php

namespace App\Http\Controllers\Feedback;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feedback;
use App\Http\Requests\Feedback\FeedbackCreateRequest;
use Illuminate\Support\Facades\Auth;


class FeedbackController extends Controller
{
    public function __construct()
    {
        // Same check as the catalog: not logged in (or wrong role) = back to the login page with a message.
        // Any logged-in customer or admin can write a testimonial or a report.
        $this->middleware('catalog.access:SPDSSAdministrator,RegisteredCustomer')->only(['create', 'create2', 'store']);

        // Anyone can view the Feedback page; only admins can delete.
        $this->middleware('catalog.access:SPDSSAdministrator,null')->only(['destroy']);
    }

    /**
     * Feedback page (open to everyone): every testimonial and report, newest first,
     * with who sent it and when. The Delete button only shows for admins.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $entry = Feedback::latest()->get();

        return view('feedback/index')->with('feedback', $entry);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $feedback = new Feedback;
        return view('feedback/create')->with('feedback', $feedback);
    }

    public function create2()
    {
        $feedback = new Feedback;
        return view('feedback/create2')->with('feedback', $feedback);
    }

    /**
     * Save a testimonial or report, with the account that sent it.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(FeedbackCreateRequest $request)
    {
        Feedback::create([
            'type' => $request->type,
            'testimonial' => $request->testimonial,
            'name' => Auth::user()->name,
        ]);

        $message = $request->type == 'report'
            ? 'Thanks, your report was sent to the admins.'
            : 'Thanks, your testimonial has been posted.';

        return redirect(url('testimonials'))->with('status', $message);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $entry = Feedback::findOrFail($id);
        $entry->delete();
        return redirect()->back();
    }
}