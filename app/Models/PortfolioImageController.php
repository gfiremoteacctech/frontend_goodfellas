<?php

namespace App\Http\Controllers;
use App\Models\Portfolio;
use App\Models\portfolio_image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Activity;
use App\Models\Login;

use Session;


class PortfolioImageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        $portfolio_image = Portfolio::where('id', $id)->first();
        
        //return $portfolio_image; 
        return view('portfolio.portfolio_image.editimage', compact('portfolio_image'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($portfolioId)
    {
        //$portfolio_image = portfolio_image::where('portfolio_id', $portfolio_image->id)->get();
		
        return view('portfolio.portfolio_image.createimage', compact('portfolioId'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $activity = new Activity;

        $uId = Auth::id();
        $user = Login::where('id',$uId)->first();
    
        $activity->fullname = $user->fullname;
        $activity->logs = "Menambahkan Image di Portfolio Image".$request->logs;

        $request->validate([
            'portfolio_image' => 'required'
        ]);
        
        $activity->save();
		//dd($request->portfolio_id);
        $portObj = portfolio_image::create($request->all());
		$portObj->portfolio_id = $request->portfolio_id;
		
		$portfolioInfo = Portfolio::where('id', $request->portfolio_id)->first(); 
		
		if($file = $request->hasFile('portfolio_image')) {
            //dd(public_path());
			$file = $request->file('portfolio_image') ;
			$fileName = $file->getClientOriginalName() ;
			$destinationPath = '/home/gfde9221/public_html/.well-knownalbum/'.$request->portfolio_id.'/';
			
			if (!file_exists($destinationPath)) {
				mkdir($destinationPath, 0755, true);
			}
			
			//dd($destinationPath);
			$file->move($destinationPath,$fileName);
			$portObj->portfolio_image = 'https://gfdesainkreasi.com/.well-knownalbum/'.$request->portfolio_id.'/'.$fileName;
			
			
		}
		
		$portObj->save();
		
		//dd($portObj);

        return redirect()->route('index.portfolioImage',$request->portfolio_id);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\portfolio_image  $portfolio_image
     * @return \Illuminate\Http\Response
     */
    public function show(portfolio_image $portfolio_image)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\portfolio_image  $portfolio_image
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $portImgObj = portfolio_image::where('id',$id)->first();
        return view('portfolio.portfolio_image.editportfolioimage', compact('portImgObj'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\portfolio_image  $portfolio_image
     * @return \Illuminate\Http\Response
     */
    public function update($id, Request $request)
    {
        $portImgObj = portfolio_image::where('id', $id)->first();
		
		$portfolioInfo = Portfolio::where('id', $portImgObj->portfolio_id)->first(); 
		
		if($file = $request->hasFile('portfolio_image')) {
            //dd(public_path());
			$file = $request->file('portfolio_image') ;
			$fileName = $file->getClientOriginalName() ;
			$destinationPath = '/home/gfde9221/public_html/.well-knownalbum/'.$portfolioInfo->id.'/';
			
			if (!file_exists($destinationPath)) {
				mkdir($destinationPath, 0755, true);
			}
			
			//dd($destinationPath);
			$file->move($destinationPath,$fileName);
			$portImgObj->portfolio_image = 'https://gfdesainkreasi.com/.well-knownalbum/'.$portfolioInfo->id.'/'.$fileName;
			
			
		}
		
		$portImgObj->save();
		
		//dd($portObj);

        return redirect()->route('index.portfolioImage',$portfolioInfo->id);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\portfolio_image  $portfolio_image
     * @return \Illuminate\Http\Response
     */
    public function destroy(portfolio_image $portfolio_image)
    {
        //
    }
	
	public function delete($id){
		$portImage = portfolio_image::where('id', $id)->first();
		$portImage->delete();
		
		
		return redirect()->route('index.portfolioImage',$portImage->portfolio_id);
	}
}
