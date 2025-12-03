<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\Contact;
use App\Models\Feedback;
use App\Models\Agenda;
use App\Models\News;
use App\Models\Mapel;

class PageController extends Controller
{
	public function home()
	{
		$page = Page::firstWhere('slug', 'home');
		$agendas = [];
		$news = [];
		$mapels = [];

		try {
			$agendas = Agenda::where('is_public', true)->latest()->take(6)->get();
		} catch (\Exception $e) {
			// silently ignore if table not present in local dev
		}

		try {
			$news = News::latest()->take(6)->get();
		} catch (\Exception $e) {
			// ignore
		}

		try {
			$mapels = Mapel::orderBy('grade_level','asc')->get();
		} catch (\Exception $e) {
			// ignore
		}

		return view('pages.home', compact('page','agendas','news','mapels'));
	}

	public function profile()
	{
		$page = Page::firstWhere('slug', 'profile');
		return view('pages.profile', compact('page'));
	}

	public function agenda()
	{
		$agendas = [];
		try {
			$agendas = Agenda::where('is_public', true)->latest()->paginate(10);
		} catch (\Exception $e) {
			$agendas = collect();
		}

		return view('pages.agenda', compact('agendas'));
	}

	public function agendaShow(Agenda $agenda)
	{
		return view('pages.agenda_detail', compact('agenda'));
	}

	public function mapel()
	{
		$mapels = collect();
		try {
			$mapels = Mapel::orderBy('grade_level','asc')->get();
		} catch (\Exception $e) {
			// ignore
		}

		return view('pages.mapel', compact('mapels'));
	}

	public function contact()
	{
		$contact = Contact::first();
		return view('pages.contact', compact('contact'));
	}

	public function submitFeedback(Request $request)
	{
		$data = $request->validate([
			'name' => 'nullable|string|max:191',
			'email' => 'nullable|email|max:191',
			'message' => 'required|string',
		]);

		Feedback::create($data);

		return redirect()->route('contact')->with('success','Terima kasih atas feedback Anda.');
	}
}
