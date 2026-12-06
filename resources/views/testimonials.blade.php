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

  .card-image
  {
      
      height: 280px;
      width: 500px;
      margin-bottom:5px;
      background-size:cover;
      border-radius: 5%;
  }

  .image1
  {
      background-image: url('https://www.boardeffect.com/wp-content/uploads/2018/03/Balancing-Board-Transparency-With-Privacy.jpg');
  }

  .image2
  {
      background-image: url('https://www.providesupport.com/blog/wp-content/uploads/2018/03/4-Dimensions-of-Customer-Trust.jpg');
  }

  .image3
  {
      background-image: url('https://sunpower.maxeon.com/au/sites/default/files/styles/hero_image_1920_auto/public/2021-07/Sunpower-maxeon-common-problems-solar-panels-roof-issues_hero%20.jpg?itok=5Emei5i2');
  }

  .card h2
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
    
    .btn-block {
      margin-top: 20px;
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
    
    .btn {
        position: relative;
        top: -10px;
    }
    .test {
        text-align: center;
            color: black;
    }

    /* Posted testimonials: one white box per testimonial, with who and when underneath */
    .testimonial-list {
        width: 100%;
        max-width: 1020px;
        margin: 10px auto;
        padding: 0 10px;
        box-sizing: border-box;
    }

    .testimonial-item {
        background: white;
        border-radius: 15px;
        padding: 15px 20px;
        margin: 10px 0;
    }

    .testimonial-item p {
        margin: 0 0 8px;
        font-size: 18px;
    }

    .testimonial-item small {
        color: #777;
        font-size: 14px;
    }

    .page-status {
        max-width: 500px;
        margin: 10px auto;
        padding: 10px 14px;
        border-radius: 8px;
        background: #e6f4ea;
        color: #1e6b32;
        text-align: center;
        font-size: 16px;
    }
</style>

<br>
<br>
<br>
<div class="con">
  <h2>Testimonials and Reports</h2>
</div>    

@if (session('status'))
  {{-- "Thanks, your testimonial has been posted." after sending one --}}
  <p class="page-status" role="status">{{ session('status') }}</p>
@endif
<section class="container">
<!-- hello--> 
  <div class="card">
      <h2>Why leave a testimonial?</h2>
      <div class = "card-image image2"></div>
      <p>An honest testimonial from you based on your expriance can help prove legitimacy to other potentail users.</p>
  </div>

  <div class="card">
      <h2>Which testimonials are shown?</h2>
      <div class = "card-image image1"></div>
      <p>All registered customer testimonials which are submitted are shown for transparency, with moderation under the SPDSS community guidelines.</p>          
  </div>

  <div class="card">
      <h1>Registered Customer Feedback Form</h1>
        <p>Please take a few minutes to give us feedback about our service by providing us with a testimonial of your experience. The infornation you provide would help us determaine if we where successful in the creation of a solar panel suggestion system. We thank you for your participation.</p>
            
            
            <br>
            <h3>Leave your testimonial here by clicking the "add item" button below</h3>
            
            <center><a class="btn" style="padding: 5px 10px;" href="{{ route('feedback.create') }} ">Add Item</a></center>
     
              
     
  </div>

  <div class="card">
      <h1>Registered Customer Feedback Report</h1>
        <p>If you enconter any issues which require action from an admin, then leave a report which will be reviewed by an admin as soon as possible. The infornation you provide would only be visible to our system admins. We thank you for your participation.</p>
            
            
            <br>
            <h3>Leave your reports here by clicking the "add item" button below</h3>
            
            <center><a class="btn" style="padding: 5px 10px;" href="{{ route('feedback.create2') }} ">Add Report</a></center>
     
              
     
  </div>
</section>

{{-- Every testimonial customers have posted, newest first. Reports are not shown here: only admins see those. --}}
<section class="testimonial-list">
  <div class="con">
    <h2>What customers say</h2>
  </div>

  @forelse ($testimonials as $item)
    <div class="testimonial-item">
      <p>{{ $item->testimonial }}</p>
      <small>by {{ $item->user->name ?? 'a former customer' }} @ {{ $item->created_at->timezone('America/Barbados')->format('g:i A, j M Y') }}</small>
    </div>
  @empty
    <div class="testimonial-item">
      <p>No testimonials yet. Be the first to leave one.</p>
    </div>
  @endforelse
</section>
@endsection