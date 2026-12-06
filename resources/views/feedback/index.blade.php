@extends('layouts.app')

@section('content')
<!-- Styles -->
<style>
        .container
        {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }   
        
        .card
        {
            background: white;
            width: 500px;
            margin: 10px;
            border-radius: 15px;
        }

        .cardc
        {
            position: absolute;
            display: none;
            background: white;
            width: 500px;
            margin-left: auto;
            margin-right: auto;
            border-radius: 15px;
        }
        .card-image
        {
            
            height: 150px;
            width: 500px;
            margin-bottom:15px;
            background-size:cover;
            border-radius: 5%;
        }

        .image1
        {
            background-image: url('https://www.treehugger.com/thmb/1GDveahdHGkPO29NhBKuJPgniIw=/4368x2457/smart/filters:no_upscale()/house-with-solar-panels-174673282-ab883d486cb043a985efd2f5020381d0.jpg');
        }

        .image2
        {
            background-image: url('https://image.freepik.com/free-photo/tax-concept-1040-tax-form-with-calculator-desk-finance-time_359031-12451.jpg');
        }

        .image3
        {
            background-image: url('https://sunpower.maxeon.com/au/sites/default/files/styles/hero_image_1920_auto/public/2021-07/Sunpower-maxeon-common-problems-solar-panels-roof-issues_hero%20.jpg?itok=5Emei5i2');
        }

        .card h3
        {
           text-align: center;
        }

        .card p
        {
            height: 110px;
            padding-bottom: 20px;
            font-size :18px;
        }
    
    .con
        {
            font-size: 40px;
            text-align: center;
            color: black;
            -webkit-text-fill-color: white;
            -webkit-text-stroke-width: 2px;
            -webkit-text-stroke-color: black;
        }


        .background1
        {
            background-image: url('https://solarworksca.com/wp-content/uploads/2018/01/banner-finance-incentives.jpg');
            background-size: cover;
            background-position: center;
            height: 100px;
            font-size: 20px;
        }

        .background1 h1
        {
            padding-top: 30px;
            text-align: center;
            color: black;
            -webkit-text-fill-color: white;
            -webkit-text-stroke-width: 2px;
            -webkit-text-stroke-color: black;
        }
    
    #spdssreview
  {
    margin-left: 15%;
  }
    
    .btn {
      
      text-align: center;
        width: 150px;
      padding: 10px;
      border: none;
      -webkit-border-radius: 5px; 
      -moz-border-radius: 5px; 
      border-radius: 5px; 
      font-size: 16px;
      cursor: pointer;
        margin: auto;
      }

      /* Feedback table: type badge, message, who sent it, when */
      #feedbackTable {
          width: 100%;
          border-collapse: collapse;
          font-size: 16px;
      }

      #feedbackTable th,
      #feedbackTable td {
          padding: 10px 8px;
          border-bottom: 1px solid #e3e3e3;
          text-align: left;
          vertical-align: top;
      }

      #feedbackTable th {
          border-bottom: 2px solid #adadad;
      }

      .fb-type {
          display: inline-block;
          padding: 2px 10px;
          border-radius: 12px;
          font-size: 14px;
          font-weight: 700;
          color: white;
      }

      .fb-type.testimonial { background: #2691d9; }
      .fb-type.report      { background: #d9534f; }

      .fb-meta {
          color: #777;
          font-size: 14px;
          white-space: nowrap;
      }

      .darken {
        position: fixed;
    background-color: rgba(0, 0, 0, 0.80);
    display: none;
    top:0;
    bottom: 0;
    right: 0;
    left: 0;
      }
    </style>

    <br>
    <br>
    <br>
    <div class="con">
        <h3>Feedback</h3>
    </div>
    <section class="container">
	<div class="relative flex items-top justify-center min-h-screen bg-gray-100 sm:items-center sm:pt-0" style="--bg-opacity: 0;">
            <div style="background-color: white; padding-left: 20px; padding-right: 20px; padding-bottom: 10px;">
                <h1 style="text-align: center;">Testimonials and Reports</h1>
                <br>

                <table id="feedbackTable">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Message</th>
                            <th>Sent by</th>
                            @if (Auth::check() && Auth::user()->role == 'SPDSSAdministrator')
                                <th></th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($feedback as $item)
                        <tr>
                            <td><span class="fb-type {{ $item->type }}">{{ ucfirst($item->type) }}</span></td>
                            <td>{{ $item->testimonial }}</td>
                            <td class="fb-meta">
                                {{ $item->name ?? 'a former customer' }} @ {{ $item->created_at->timezone('America/Barbados')->format('g:i A, j M Y') }}
                            </td>
                            {{-- Delete only for admins --}}
                            @if (Auth::check() && Auth::user()->role == 'SPDSSAdministrator')
                            <td>
                                {!! Form::open(['method' =>'delete', 'action' =>
                                ['App\Http\Controllers\Feedback\FeedbackController@destroy',
                                $item->id]]) !!}
                                {!! Form::submit('Delete', ['class' => 'admin-btn', 'onclick' => 'ConfirmDelete()']) !!}
                                {!! Form::close() !!}
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">No testimonials or reports yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
        </div>
        </div>
    </section>

@endsection