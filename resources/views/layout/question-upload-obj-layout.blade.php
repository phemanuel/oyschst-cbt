<!DOCTYPE html>

<html>

<head>

  <meta charset="utf-8">

  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <title>@yield('pageTitle')</title>

  <!-- Tell the browser to be responsive to screen width -->

  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <link rel="shortcut icon" href="{{ asset('/favicon.png') }}">

  <!-- Tell the browser to be responsive to screen width -->

  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <!-- Bootstrap 3.3.7 -->

  <link rel="stylesheet" href="{{asset('dashboard/bower_components/bootstrap/dist/css/bootstrap.min.css')}}">

  <!-- Font Awesome -->

  <link rel="stylesheet" href="{{asset('dashboard/bower_components/font-awesome/css/font-awesome.min.css')}}">

  <!-- Ionicons -->

  <link rel="stylesheet" href="{{asset('dashboard/bower_components/Ionicons/css/ionicons.min.css')}}">

  <!-- Theme style -->

  <link rel="stylesheet" href="{{asset('dashboard/dist/css/AdminLTE.min.css')}}">

  <!-- AdminLTE Skins. Choose a skin from the css/skins

       folder instead of downloading all of them to reduce the load. -->

  <link rel="stylesheet" href="{{asset('dashboard/dist/css/skins/_all-skins.min.css')}}">

  <!-- Morris chart -->

  <link rel="stylesheet" href="{{asset('dashboard/bower_components/morris.js/morris.css')}}">

  <!-- jvectormap -->

  <link rel="stylesheet" href="{{asset('dashboard/bower_components/jvectormap/jquery-jvectormap.css')}}">

  <!-- Date Picker -->

  <link rel="stylesheet" href="{{asset('dashboard/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css')}}">

  <!-- Daterange picker -->

  <link rel="stylesheet" href="{{asset('dashboard/bower_components/bootstrap-daterangepicker/daterangepicker.css')}}">

  <!-- bootstrap wysihtml5 - text editor -->

  <link rel="stylesheet" href="{{asset('dashboard/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css')}}">



  <style>

    .example-modal .modal {

      position: relative;

      top: auto;

      bottom: auto;

      right: auto;

      left: auto;

      display: block;

      z-index: 1;

    }



    .example-modal .modal {

      background: transparent !important;

    }

  </style>

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

  <!--[if lt IE 9]>

  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>

  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>

  <![endif]-->



  <!-- Google Font -->

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

<style>

.info-btn:hover {

    background-color: #31b0d5; /\ slightly darker on hover /

    transform: translateY(-1px); /\ subtle lift effect /

    box-shadow: 0 2px 6px rgba(0,0,0,0.2);

}

</style>

<style>

.start-import-btn:hover {

    background-color: #0056b3; /\ slightly darker on hover /

    transform: translateY(-2px); /\ subtle lift effect /

    box-shadow: 0 5px 10px rgba(0,0,0,0.3);

}

</style>

</head>

<body class="hold-transition skin-blue sidebar-mini">

<div class="wrapper">



  <header class="main-header">

    <!-- Logo -->

    <a href="{{route('admin-dashboard')}}" class="logo">

      <!-- mini logo for sidebar mini 50x50 pixels -->

      <span class="logo-mini"><b>A</b>dmin</span>

      <!-- logo for regular state and mobile devices -->

      <span class="logo-lg"><img src="{{asset($collegeSetup->avatar)}}" alt="College Logo" width="30" height="30"> <b>Admin</b></span>

    </a>

    <!-- Header Navbar: style can be found in header.less -->

    <nav class="navbar navbar-static-top">

      <!-- Sidebar toggle button-->

      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">

        <span class="sr-only">Toggle navigation</span>

        <span class="icon-bar"></span>

        <span class="icon-bar"></span>

        <span class="icon-bar"></span>

      </a>



      <div class="navbar-custom-menu">

        <ul class="nav navbar-nav"> 

          <!-- User Account: style can be found in dropdown.less -->

          <li class="dropdown user user-menu">

            <a href="#" class="dropdown-toggle" data-toggle="dropdown">

              <img src="{{asset('dashboard/dist/img/avatar5.png')}}" class="user-image" alt="User Image">

              <span class="hidden-xs">{{auth()->user()->name}}</span>

            </a>

            <ul class="dropdown-menu">

              <!-- User image -->

              <li class="user-header">

                <img src="{{asset('dashboard/dist/img/avatar5.png')}}" class="img-circle" alt="User Image">



                <p>

                  {{auth()->user()->name}}

                  <small>Signed in</small>

                </p>

              </li>



              <li class="user-footer">

                <div class="pull-left">

                  <a href="#" class="btn btn-default btn-flat">Profile</a>

                </div>

                <div class="pull-right">

                  <a href="{{route('logout')}}" class="btn btn-default btn-flat">Log out</a>

                </div>

              </li>

            </ul>

          </li>

          <!-- Control Sidebar Toggle Button -->

          <!-- <li>

            <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>

          </li> -->

        </ul>

      </div>

    </nav>

  </header>

  <!-- Left side column. contains the logo and sidebar -->

  <aside class="main-sidebar">

    <!-- sidebar: style can be found in sidebar.less -->

    <section class="sidebar">

      <!-- Sidebar user panel -->

      <div class="user-panel">

        <div class="pull-left image">

          <img src="dashboard/dist/img/avatar5.png" class="img-circle" alt="User Image">

        </div>

        <div class="pull-left info">

          <p>{{auth()->user()->name}}</p>

          <a href="#"><i class="fa fa-circle text-success"></i> Online</a>

        </div>

      </div>



      <!-- sidebar menu: : style can be found in sidebar.less -->

      <ul class="sidebar-menu" data-widget="tree">

        <li class="header">MAIN NAVIGATION</li>



        <li>

          <a href="{{route('admin-dashboard')}}">

            <i class="fa fa-dashboard"></i> <span>Dashboard</span>

            <span class="pull-right-container">

              <i class="fa fa-angle-left pull-right"></i>

            </span>

          </a>          

        </li>

        <li>

          <a href="{{route('exam-setting')}}">

            <i class="fa fa-th"></i> <span>Exam Setting</span>

            <span class="pull-right-container">

              <i class="fa fa-angle-left pull-right"></i>

            </span>

          </a>

        </li> 

        <li class="active">

          <a href="{{route('question')}}">

            <i class="fa fa-share"></i> <span>Question Bank</span>

            <span class="pull-right-container">

              <i class="fa fa-angle-left pull-right"></i>

            </span>

          </a>

        </li> <li>

          <a href="{{route('student-list')}}">

            <i class="fa fa-book"></i> <span>Student List/Upload</span>

            <span class="pull-right-container">

              <i class="fa fa-angle-left pull-right"></i>

            </span>

          </a>

        </li>

        <li>

          <a href="{{route('login-status')}}">

            <i class="fa fa-user"></i> <span>Student Login/Exam Status</span>

            <span class="pull-right-container">

              <i class="fa fa-angle-left pull-right"></i>

            </span>

          </a>

        </li>  <li>

          <a href="{{route('change-course')}}">

            <i class="fa fa-laptop"></i> <span>Change of Course</span>

            <span class="pull-right-container">

              <i class="fa fa-angle-left pull-right"></i>

            </span>

          </a>

        </li>

        <li>

          <a href="{{route('users')}}">

            <i class="fa fa-user"></i> <span>Users</span>

            <span class="pull-right-container">

              <i class="fa fa-angle-left pull-right"></i>

            </span>

          </a>          

        </li>

        <li>

          <a href="{{route('admin-setup')}}">

            <i class="fa fa-table"></i> <span>Admin Setup</span>

            <span class="pull-right-container">

              <i class="fa fa-angle-left pull-right"></i>

            </span>

          </a>

        </li>

        <li>

          <a href="{{route('report')}}">

            <i class="fa fa-folder"></i> <span>Report</span>

            <span class="pull-right-container">

              <i class="fa fa-angle-left pull-right"></i>

            </span>

          </a>

        </li>

        <li>

          <a href="{{route('logout')}}">

            <i class="fa fa-power-off"></i> <span>Logout</span>

            <span class="pull-right-container">

              <i class="fa fa-angle-left pull-right"></i>

            </span>

          </a>

        </li>



      </ul>

    </section>

    <!-- /.sidebar -->

  </aside>



  <!-- Content Wrapper. Contains page content -->

  <div class="content-wrapper">

    <!-- Content Header (Page header) -->

    <section class="content-header">

      <h1>

        Question Upload(Objectives)        

      </h1>

      <ol class="breadcrumb">

        <li><a href="{{route('admin-dashboard')}}"><i class="fa fa-dashboard"></i> Home</a></li>

        <li><a href="{{route('question')}}">Question Bank</a></li>        

        <li class="active">Question Upload(Objectives)</li>

      </ol>

    </section>



    <!-- Main content -->

    <section class="content">

      <div class="row">

        <!-- left column -->

        <div class="col-md-6">

          <!-- general form elements -->

          <div class="box box-primary">

            <div class="box-header with-border">

            <table width="100%">

<tr>

                  <td width="88%"><h3 class="box-title">Upload single question at a time.</h3></td>

    <td width="12%"><p align="right"><a href="{{ route('question') }}" class="btn btn-success" style="margin-top: 10px;">

    <i class="fa fa-arrow-left"></i> Back to Questions

</a></p></td>

  </tr>

                <tr>

                  <td><button type="button" class="btn btn-sm info-btn" 

        data-toggle="modal" data-target="#modal-success" 

        style="border-radius: 4px; 

               padding: 6px 14px; 

               background-color: #5bc0de; /\ light blue /

               color: #fff; /\ white text /

               font-size: 14px; /\ slightly larger /

               font-weight: bold;

               border: none; 

               transition: all 0.3s;">

    <i class="fa fa-info-circle"></i> Get more info about this module

</button></td>

                  <td></td>

                </tr>

              </table>



            </div>

            @if(session('success'))

            <div class="alert alert-success">

              {{ session('success') }}

            </div>

          @elseif(session('error'))

            <div class="alert alert-danger">

              {{ session('error') }}

            </div>

            @endif  

            <!-- /.box-header -->

            <!-- form start -->

            <form role="form" action="{{route('question-upload-obj.action')}}" method="post" enctype="multipart/form-data">

              @csrf              

              <div class="box-body"> 

              <div class="form-group">

                  <label for="exampleInputEmail1">Exam View Type</label>

                  <select name="exam_view_type" id="" class="form-control"> 

                    <option value="Single-Page">Single-Page</option>                 

                  <option value="Multi-Page">Multi-Page</option>                  

                  </select>

                </div>             

                @error('exam_view_type')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror 

              <div class="form-group">

                  <label>Academic Session</label>

                  <select name="session1" id="filter-session" class="form-control">

                      <!-- <option value="">All</option> -->

                  </select>

              </div>

                @error('session1')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror

                <div class="form-group">

                  <label for="exampleInputEmail1">Programme</label>

                  <select name="department" class="form-control">

                  <!-- <option value="{{old('department')}}" selected>{{old('department')}}</option>                   -->

                  @foreach($dept as $rd)

        <option value="{{$rd->department}}">{{$rd->department}}</option>

        @endforeach

                  </select>

                </div>   

                <p><a href="{{route('add-department')}}"><u> Create Programme</u> </a></p>          

                @error('department')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror

                <div class="form-group">

                  <label for="exampleInputEmail1">Level</label>

                  <select name="level" id="" class="form-control">

                  <!-- <option value="{{old('level')}}" selected>{{old('level')}}</option>                   -->

                  @foreach($level as $rd)

        <option value="{{$rd->level}}">{{$rd->level}}</option>

        @endforeach

                  </select>

                </div> 

                <p><a href="{{route('add-class')}}"><u> Create Class/Level</u> </a></p>            

                @error('level')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror      

                <div class="form-group">

                  <label for="exampleInputEmail1">Semester</label>

                  <select name="semester" id="" class="form-control">                   

        <option value="First">First</option>

        <option value="Second">Second</option>

                  </select>

                </div>          

                <!-- <div class="form-group">

                  <label for="exampleInputEmail1">Exam Category</label>

                  <select name="exam_category" id="" class="form-control">

                  <option value="GENERAL" selected>GENERAL</option> 

                  <option value="SEMESTER">SEMESTER</option> 

                  </select>

                </div>             

                @error('exam_category')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror -->

                <div class="form-group">

                  <label for="exampleInputEmail1">Exam Type</label>

                  <select name="exam_type" id="" class="form-control">

                  <!-- <option value="{{old('exam_type')}}" selected>{{old('exam_type')}}</option>                   -->

                  @foreach($examType as $rd)

        <option value="{{$rd->exam_type}}">{{$rd->exam_type}}</option>

        @endforeach

                  </select>

                </div>     

                <p><a href="{{route('exam-type')}}"><u> Create Exam Type</u> </a></p>        

                @error('exam_type')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror

                <div class="form-group">

                  <label for="exampleInputEmail1">Subject/Course</label>

                  <select name="course" id="" class="form-control">                  

                  @foreach($courseData as $rd)

                  <option value="{{$rd->course}}">{{$rd->course}}</option>

                  @endforeach

                  </select>

                </div>   

                <p><a href="{{route('add-subject')}}"><u> Create Subject/Course</u> </a></p>         

                @error('course')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror

                <div class="form-group">

                  <label for="exampleInputEmail1">Total No of questions to upload</label>

                  <select name="upload_no_of_qst" class="form-control">

                 <option value="10" selected>10</option>

                  <option value="20">20</option>

                  <option value="30">30</option>

                  <option value="40">40</option>

                  <option value="50">50</option>

                  <option value="60">60</option>

                  <option value="70">70</option>

                  <option value="80">80</option>

                  <option value="90">90</option>

                  <option value="100">100</option>

                  <option value="150">150</option>

                  <option value="200">200</option>

                  <option value="250">250</option>

                  <option value="300">300</option>

                  <option value="350">350</option>

                  <option value="400">400</option>

                  <option value="450">450</option>

                  <option value="500">500</option>

                </select>

                </div>             

                @error('upload_no_of_qst')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror

                <div class="form-group">

                  <label for="exampleInputEmail1">No of questions for student</label>

                  <select name="no_of_qst" class="form-control">

                  <option value="10" selected>10</option>

                  <option value="20">20</option>

                  <option value="30">30</option>

                  <option value="40">40</option>

                  <option value="50">50</option>

                  <option value="60">60</option>

                  <option value="70">70</option>

                  <option value="80">80</option>

                  <option value="90">90</option>

                  <option value="100">100</option>

                  <!-- <option value="20">150</option>

                  <option value="30">200</option>

                  <option value="40">250</option>

                  <option value="50">300</option>

                  <option value="60">350</option>

                  <option value="70">400</option>

                  <option value="80">450</option>

                  <option value="90">500</option> -->

                </select>

                </div>             

                @error('no_of_qst')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror

                <div class="form-group">

                  <label for="exampleInputEmail1">Exam Duration(Minutes)</label>

                  <input type="text" name="duration" class="form-control" value="{{old('duration')}}">

                </div>             

                @error('duration')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror

                <div class="form-group">

                  <label for="exampleInputEmail1">Exam Date(mm/dd/yy)</label>

                <div class="input-group date">

                  <div class="input-group-addon">

                    <i class="fa fa-calendar"></i>

                  </div>

                  <input type="text" class="form-control pull-right" id="datepicker" name="exam_date" value="{{old('exam_date')}}">

                </div> 

  </div>           

                @error('exam_date')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror



              </div>

              <!-- /.box-body -->



              <div class="box-footer">

                <button type="submit" class="btn btn-success start-import-btn" 

        style="border-radius: 4px; 

               padding: 8px 20px; 

               font-size: 15px; 

               font-weight: bold; 

               box-shadow: 0 3px 6px rgba(0,0,0,0.2); 

               transition: all 0.3s;">

    <i class="fa fa-upload"></i> Start Upload

</button>

              </div>

            </form>

          </div>

          <!-- /.box -->



        </div>

        <!--/.col (left) -->





<!-- left column -->

<div class="col-md-6">

          <!-- general form elements -->

          <div class="box box-primary">

            <div class="box-header with-border">

            <table width="100%">

<tr>

                  <td width="88%"><h3 class="box-title">Import all Questions.(Excel/CSV format)</h3></td>

    <td width="12%"><p align="right"><a href="{{ route('question') }}" class="btn btn-success" style="margin-top: 10px;">

    <i class="fa fa-arrow-left"></i> Back to Questions

</a></p></td>

  </tr>

                <tr>

                  <td><button type="button" class="btn btn-sm info-btn" 

        data-toggle="modal" data-target="#modal-success1" 

        style="border-radius: 4px; 

               padding: 6px 14px; 

               background-color: #5bc0de; /\ light blue /

               color: #fff; /\ white text /

               font-size: 14px; /\ slightly larger /

               font-weight: bold;

               border: none; 

               transition: all 0.3s;">

    <i class="fa fa-info-circle"></i> Get more info about this module

</button></td>

                  <td></td>

                </tr>

              </table>

            </div>

            @if(session('success-import'))

            <div class="alert alert-success">

              {{ session('success-import') }}

            </div>

          @elseif(session('error-import'))

            <div class="alert alert-danger">

              {{ session('error-import') }}

            </div>

            @endif  

            <!-- /.box-header -->

            <!-- form start -->

            <form role="form" action="{{route('question-upload-obj-import.action')}}" method="post" enctype="multipart/form-data">

              @csrf              

              <div class="box-body">  

              <div class="form-group">

                  <label for="exampleInputEmail1">Exam View Type</label>

                  <select name="exam_view_type" id="" class="form-control">                  

                  <option value="Single-Page">Single-Page</option>                 

                  <option value="Multi-Page">Multi-Page</option> 

                  </select>

                </div>             

                @error('exam_view_type')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror

               <div class="form-group">

                  <label>Academic Session</label>

                  <select name="session1" id="filter-session1" class="form-control">



                  </select>

              </div>             

                @error('session1')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror

                <div class="form-group">

                  <label for="exampleInputEmail1">Programme</label>

                  <select name="department" class="form-control">

                  <!-- <option value="{{old('department')}}" selected>{{old('department')}}</option>                   -->

                  @foreach($dept as $rd)

        <option value="{{$rd->department}}">{{$rd->department}}</option>

        @endforeach

                  </select>

                </div>   

                <p><a href="{{route('add-department')}}"><u> Create Programme</u> </a></p>          

                @error('department')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror

                <div class="form-group">

                  <label for="exampleInputEmail1">Level</label>

                  <select name="level" id="" class="form-control">

                  <!-- <option value="{{old('level')}}" selected>{{old('level')}}</option>                   -->

                  @foreach($level as $rd)

        <option value="{{$rd->level}}">{{$rd->level}}</option>

        @endforeach

                  </select>

                </div> 

                <p><a href="{{route('add-class')}}"><u> Create Class/Level</u> </a></p>  

                <div class="form-group">

                  <label for="exampleInputEmail1">Semester</label>

                  <select name="semester" id="" class="form-control"> 

                        <option value="First">First</option>

        <option value="Second">Second</option>

                  </select>

                </div>          

                @error('level')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror                

                <!-- <div class="form-group">

                  <label for="exampleInputEmail1">Exam Category</label>

                  <select name="exam_category" id="" class="form-control">

                  <option value="GENERAL" selected>GENERAL</option> 

                  <option value="SEMESTER">SEMESTER</option> 

                  </select>

                </div>             

                @error('exam_category')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror -->

                <div class="form-group">

                  <label for="exampleInputEmail1">Exam Type</label>

                  <select name="exam_type" id="" class="form-control">

                  <!-- <option value="{{old('exam_type')}}" selected>{{old('exam_type')}}</option>                   -->

                  @foreach($examType as $rd)

        <option value="{{$rd->exam_type}}">{{$rd->exam_type}}</option>

        @endforeach

                  </select>

                </div>     

                <p><a href="{{route('exam-type')}}"><u> Create Exam Type</u> </a></p>        

                @error('exam_type')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror

                <div class="form-group">

                  <label for="exampleInputEmail1">Subject/Course</label>

                  <select name="course" id="" class="form-control">                  

                  @foreach($courseData as $rd)

                  <option value="{{$rd->course}}">{{$rd->course}}</option>

                  @endforeach

                  </select>

                </div>   

                <p><a href="{{route('add-subject')}}"><u> Create Subject/Course</u> </a></p>         

                @error('course')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror

                <div class="form-group">

                  <label for="exampleInputEmail1">Total No of questions to upload</label>

                  <select name="upload_no_of_qst" class="form-control">

                  <option value="10" selected>10</option>

                  <option value="20">20</option>

                  <option value="30">30</option>

                  <option value="40">40</option>

                  <option value="50">50</option>

                  <option value="60">60</option>

                  <option value="70">70</option>

                  <option value="80">80</option>

                  <option value="90">90</option>

                  <option value="100">100</option>

                  <option value="150">150</option>

                  <option value="200">200</option>

                  <option value="250">250</option>

                  <option value="300">300</option>

                  <option value="350">350</option>

                  <option value="400">400</option>

                  <option value="450">450</option>

                  <option value="500">500</option>

                </select>

                </div>             

                @error('upload_no_of_qst')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror

                <div class="form-group">

                  <label for="exampleInputEmail1">No of questions for student</label>

                  <select name="no_of_qst" class="form-control">

                  <option value="10" selected>10</option>

                  <option value="20">20</option>

                  <option value="30">30</option>

                  <option value="40">40</option>

                  <option value="50">50</option>

                  <option value="60">60</option>

                  <option value="70">70</option>

                  <option value="80">80</option>

                  <option value="90">90</option>

                  <option value="100">100</option>

                  <option value="150">150</option>

                  <option value="200">200</option>

                  <option value="250">250</option>

                  <!-- <option value="20">150</option>

                  <option value="30">200</option>

                  <option value="40">250</option>

                  <option value="50">300</option>

                  <option value="60">350</option>

                  <option value="70">400</option>

                  <option value="80">450</option>

                  <option value="90">500</option> -->

                </select>

                </div>             

                @error('no_of_qst')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror

                <div class="form-group">

                  <label for="exampleInputEmail1">Exam Duration(Minutes)</label>

                  <input type="text" name="duration" class="form-control" value="{{old('duration')}}">

                </div>             

                @error('duration')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror

                <div class="form-group">

                  <label for="exampleInputEmail1">Exam Date(mm/dd/yy)</label>

                <div class="input-group date">

                  <div class="input-group-addon">

                    <i class="fa fa-calendar"></i>

                  </div>

                  <input type="text" class="form-control pull-right" id="datepicker1" name="exam_date" value="{{old('exam_date')}}">

                </div> 

  </div>           

                @error('exam_date')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror

                <div class="form-group">

                  <label for="exampleInputEmail1">File (Excel/CSV Format)</label>

                  <input type="file" name="file"  class="form-control" />

                </div>             

                @error('file')

                    <span class="invalid-feedback">{{ $message }}</span>

                @enderror 

              </div>

              <!-- /.box-body -->



              <div class="box-footer">

                <button type="submit" class="btn btn-success start-import-btn" 

        style="border-radius: 4px; 

               padding: 8px 20px; 

               font-size: 15px; 

               font-weight: bold; 

               box-shadow: 0 3px 6px rgba(0,0,0,0.2); 

               transition: all 0.3s;">

    <i class="fa fa-upload"></i> Start Import

</button>

              </div>

            </form>

          </div>

          <!-- /.box -->



        </div>

        <!--/.col (left) -->


        <!-- Download existing question bank records -->
        <div class="col-md-6">
          <div class="box box-success">
            <div class="box-header with-border">
              <h3 class="box-title"><i class="fa fa-download"></i> Download Past Questions</h3>
            </div>
            <div class="box-body">
              <p>Retrieve uploaded questions by question type, programme, exam type, semester, academic session and course.</p>
              <button type="button" class="btn btn-success" data-toggle="modal" data-target="#downloadQuestionsModal">
                <i class="fa fa-lock"></i> Access Question Downloads
              </button>
            </div>
          </div>
        </div>

        <!-- right column -->

        <div class="col-md-6">





        </div>

        <!--/.col (right) -->

      </div>

      <!-- /.row -->

    </section>

    <!-- /.content -->

  </div>



  <div class="modal modal-info fade" id="modal-success">

          <div class="modal-dialog">

            <div class="modal-content">

              <div class="modal-header">

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                  <span aria-hidden="true">×</span></button>

                <h4 class="modal-title">Upload Single Questions.</h4>

              </div>

              <div class="modal-body">

                <p>Uploading questions one at a time is suitable when you want to manually review and input each question. 

                  Here's how this process generally works:

                </p>

                  <ul>

                    <li> Select the necessary criteria.</li>

                    <li><u>Total No of Questions to upload</u>  refers to the number of questions you want to 

                      upload.</li>

                      <li><u>The No of question for student</u>  refers to how many question the student can 

                        access out of the total number of questions uploaded. i.e If the total number of questions uploaded 

                      is 100, you can decide to test the students on 50 questions only, the application pick different question from 

                    the 100 questions.</li>

                    <li> Click on Start Upload.</li>

                    <li> This will generate a dummy template for the specified no of questions.</li>

                    <li> You can start editing the questions as desired.</li>

                  </ul> 

              </div>

              <div class="modal-footer">

                <button type="button" class="btn btn-outline pull-left" data-dismiss="modal">Close</button>

                <!-- <button type="button" class="btn btn-outline">Save changes</button> -->

              </div>

            </div>

            <!-- /.modal-content -->

          </div>

          <!-- /.modal-dialog -->

        </div>

        <!-- /.modal -->



        <div class="modal modal-info fade" id="modal-success1">

          <div class="modal-dialog">

            <div class="modal-content">

              <div class="modal-header">

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                  <span aria-hidden="true">×</span></button>

                <h4 class="modal-title">Import all questions.</h4>

              </div>

              <div class="modal-body">

              <p>Importing questions from a CSV (Comma Separated Values) file is a convenient way to bulk upload questions into a system. 

                Here's how the process typically works:

                </p>

                  <ul>

                  <li><u>Exam View Type</u>  refers to whether you want Multi-Page view (10 questions per page) or 

                  Single-Page view(1 question per page).</li>

                    <li> Select the necessary criteria.</li>

                    <li><u>Total No of Questions to upload</u>  refers to the number of questions you want to 

                      upload.</li>

                      <li><u>The No of question for student</u>  refers to how many question the student can 

                        access out of the total number of questions uploaded. i.e If the total number of questions uploaded 

                      is 100, you can decide to test the students on 50 questions only, the application pick different question from 

                    the 100 questions.</li>

                    <li> Load the CSV file <br>

                    <a class="btn btn-success" href="{{route('download-question-csv')}}">You can download a sample template(Multi-Page) here.</a><br><br>

                    <a class="btn btn-primary" href="{{route('download-question-single-csv')}}">You can download a sample template(Single-Page) here.</a>

                    </li>

                    <li> Click on Start Import.</li>

                    <li> This will upload all the questions for the specified no of questions.</li>

                    <li> You can start editing the questions as desired.</li>

                  </ul> 

              </div>

              <div class="modal-footer">

                <button type="button" class="btn btn-outline pull-left" data-dismiss="modal">Close</button>

                <!-- <button type="button" class="btn btn-outline">Save changes</button> -->

              </div>

            </div>

            <!-- /.modal-content -->

          </div>

          <!-- /.modal-dialog -->

        </div>

        <!-- /.modal -->




  <!-- Protected download modal; Bootstrap 3 compatible -->
  <div class="modal fade" id="downloadQuestionsModal" tabindex="-1" role="dialog" aria-labelledby="downloadQuestionsTitle">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header bg-green">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="downloadQuestionsTitle"><i class="fa fa-download"></i> Download Past Questions</h4>
        </div>
        <div class="modal-body">
          <div id="downloadQuestionError" class="alert alert-danger" style="display:none" role="alert"></div>
          <div id="downloadQuestionSuccess" class="alert alert-success" style="display:none" role="status"></div>
          <div id="downloadQuestionGate">
            <p>Enter the administrator download password to unlock the question filters.</p>
            <form id="downloadQuestionPasswordForm">
              <div class="form-group">
                <label for="downloadQuestionPassword">Download Password</label>
                <input type="password" id="downloadQuestionPassword" class="form-control" autocomplete="off" required>
              </div>
              <button type="submit" id="downloadQuestionUnlock" class="btn btn-primary"><i class="fa fa-unlock"></i> Verify Password</button>
            </form>
          </div>
          <form id="downloadQuestionFilters" action="{{ route('admin.questions.download') }}" method="GET" style="display:none">
            <div class="form-group">
              <label for="dq_type">Exam View Type</label>
              <select name="question_type" id="dq_type" class="form-control dq-filter" required>
                <option value="">Select question type</option>
                <option value="multipage">Multi-Page</option>
                <option value="singlepage">Single-Page</option>
              </select>
            </div>
            <div class="form-group"><label for="dq_programme">Programme</label><select name="programme" id="dq_programme" class="form-control dq-filter" required disabled><option value="">Select programme</option></select></div>
            <div class="form-group"><label for="dq_level">Level</label><select name="level" id="dq_level" class="form-control dq-filter" required disabled><option value="">Select level</option></select></div>
            <div class="form-group"><label for="dq_exam_type">Exam Type</label><select name="exam_type" id="dq_exam_type" class="form-control dq-filter" required disabled><option value="">Select exam type</option></select></div>
            <div class="form-group"><label for="dq_semester">Semester</label><select name="semester" id="dq_semester" class="form-control dq-filter" required disabled><option value="">Select semester</option></select></div>
            <div class="form-group"><label for="dq_session">Academic Session</label><select name="session" id="dq_session" class="form-control dq-filter" required disabled><option value="">Select session</option></select></div>
            <div class="form-group"><label for="dq_course">Subject/Course</label><select name="course" id="dq_course" class="form-control dq-filter" required disabled><option value="">Select course</option></select></div>
            <div class="form-group">
              <label for="dq_format">Download Format</label>
              <select id="dq_format" name="format" class="form-control" required>
                <option value="pdf">PDF (printable questions)</option>
                <option value="xlsx">Excel (.xlsx)</option>
                <option value="csv">CSV (.csv)</option>
              </select>
            </div>
            <button type="submit" id="dq_download" class="btn btn-success" disabled><i class="fa fa-download"></i> Download Questions</button>
          </form>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Close</button></div>
      </div>
    </div>
  </div>

  <!-- /.content-wrapper -->

  <footer class="main-footer">

    <div class="pull-right hidden-xs">

      <b>Version</b> {{$softwareVersion->version}}

    </div>

    <strong>© 2020-<?php echo date('Y')  ?> <a target="_blank" href="{{$collegeSetup->web_url}}">{{$collegeSetup->name}}</a>.</strong>

  </footer>



  <!-- Control Sidebar -->

  <aside class="control-sidebar control-sidebar-dark">

    <!-- Create the tabs -->

    <ul class="nav nav-tabs nav-justified control-sidebar-tabs">

      <li><a href="#control-sidebar-home-tab" data-toggle="tab"><i class="fa fa-home"></i></a></li>

      <li><a href="#control-sidebar-settings-tab" data-toggle="tab"><i class="fa fa-gears"></i></a></li>

    </ul>

    <!-- Tab panes -->

    <div class="tab-content">

      <!-- Home tab content -->

      <div class="tab-pane" id="control-sidebar-home-tab">

        <h3 class="control-sidebar-heading">Recent Activity</h3>

        <ul class="control-sidebar-menu">

          <li>

            <a href="javascript:void(0)">

              <i class="menu-icon fa fa-birthday-cake bg-red"></i>



              <div class="menu-info">

                <h4 class="control-sidebar-subheading">Langdon's Birthday</h4>



                <p>Will be 23 on April 24th</p>

              </div>

            </a>

          </li>

          <li>

            <a href="javascript:void(0)">

              <i class="menu-icon fa fa-user bg-yellow"></i>



              <div class="menu-info">

                <h4 class="control-sidebar-subheading">Frodo Updated His Profile</h4>



                <p>New phone +1(800)555-1234</p>

              </div>

            </a>

          </li>

          <li>

            <a href="javascript:void(0)">

              <i class="menu-icon fa fa-envelope-o bg-light-blue"></i>



              <div class="menu-info">

                <h4 class="control-sidebar-subheading">Nora Joined Mailing List</h4>



                <p>nora@example.com</p>

              </div>

            </a>

          </li>

          <li>

            <a href="javascript:void(0)">

              <i class="menu-icon fa fa-file-code-o bg-green"></i>



              <div class="menu-info">

                <h4 class="control-sidebar-subheading">Cron Job 254 Executed</h4>



                <p>Execution time 5 seconds</p>

              </div>

            </a>

          </li>

        </ul>

        <!-- /.control-sidebar-menu -->



        <h3 class="control-sidebar-heading">Tasks Progress</h3>

        <ul class="control-sidebar-menu">

          <li>

            <a href="javascript:void(0)">

              <h4 class="control-sidebar-subheading">

                Custom Template Design

                <span class="label label-danger pull-right">70%</span>

              </h4>



              <div class="progress progress-xxs">

                <div class="progress-bar progress-bar-danger" style="width: 70%"></div>

              </div>

            </a>

          </li>

          <li>

            <a href="javascript:void(0)">

              <h4 class="control-sidebar-subheading">

                Update Resume

                <span class="label label-success pull-right">95%</span>

              </h4>



              <div class="progress progress-xxs">

                <div class="progress-bar progress-bar-success" style="width: 95%"></div>

              </div>

            </a>

          </li>

          <li>

            <a href="javascript:void(0)">

              <h4 class="control-sidebar-subheading">

                Laravel Integration

                <span class="label label-warning pull-right">50%</span>

              </h4>



              <div class="progress progress-xxs">

                <div class="progress-bar progress-bar-warning" style="width: 50%"></div>

              </div>

            </a>

          </li>

          <li>

            <a href="javascript:void(0)">

              <h4 class="control-sidebar-subheading">

                Back End Framework

                <span class="label label-primary pull-right">68%</span>

              </h4>



              <div class="progress progress-xxs">

                <div class="progress-bar progress-bar-primary" style="width: 68%"></div>

              </div>

            </a>

          </li>

        </ul>

        <!-- /.control-sidebar-menu -->



      </div>

      <!-- /.tab-pane -->

      <!-- Stats tab content -->

      <div class="tab-pane" id="control-sidebar-stats-tab">Stats Tab Content</div>

      <!-- /.tab-pane -->

      <!-- Settings tab content -->

      <div class="tab-pane" id="control-sidebar-settings-tab">

        <form method="post">

          <h3 class="control-sidebar-heading">General Settings</h3>



          <div class="form-group">

            <label class="control-sidebar-subheading">

              Report panel usage

              <input type="checkbox" class="pull-right" checked>

            </label>



            <p>

              Some information about this general settings option

            </p>

          </div>

          <!-- /.form-group -->



          <div class="form-group">

            <label class="control-sidebar-subheading">

              Allow mail redirect

              <input type="checkbox" class="pull-right" checked>

            </label>



            <p>

              Other sets of options are available

            </p>

          </div>

          <!-- /.form-group -->



          <div class="form-group">

            <label class="control-sidebar-subheading">

              Expose author name in posts

              <input type="checkbox" class="pull-right" checked>

            </label>



            <p>

              Allow the user to show his name in blog posts

            </p>

          </div>

          <!-- /.form-group -->



          <h3 class="control-sidebar-heading">Chat Settings</h3>



          <div class="form-group">

            <label class="control-sidebar-subheading">

              Show me as online

              <input type="checkbox" class="pull-right" checked>

            </label>

          </div>

          <!-- /.form-group -->



          <div class="form-group">

            <label class="control-sidebar-subheading">

              Turn off notifications

              <input type="checkbox" class="pull-right">

            </label>

          </div>

          <!-- /.form-group -->



          <div class="form-group">

            <label class="control-sidebar-subheading">

              Delete chat history

              <a href="javascript:void(0)" class="text-red pull-right"><i class="fa fa-trash-o"></i></a>

            </label>

          </div>

          <!-- /.form-group -->

        </form>

      </div>

      <!-- /.tab-pane -->

    </div>

  </aside>

  <!-- /.control-sidebar -->

  <!-- Add the sidebar's background. This div must be placed

       immediately after the control sidebar -->

  <div class="control-sidebar-bg"></div>

</div>

<!-- ./wrapper -->

<script>

document.addEventListener('DOMContentLoaded', function() {

    var select = document.getElementById('filter-session');

    var currentYear = new Date().getFullYear();

    var numberOfSessions = 10; // last 10 sessions



    for (var i = 0; i < numberOfSessions; i++) {

        var startYear = currentYear - i;

        var endYear = startYear + 1;

        var sessionText = startYear + '/' + endYear;

        var option = document.createElement('option');

        option.value = sessionText;

        option.text = sessionText;

        select.appendChild(option);

    }

});

</script>



<script>

document.addEventListener('DOMContentLoaded', function() {

    var select = document.getElementById('filter-session1');

    var currentYear = new Date().getFullYear();

    var numberOfSessions = 10; // last 10 sessions



    for (var i = 0; i < numberOfSessions; i++) {

        var startYear = currentYear - i;

        var endYear = startYear + 1;

        var sessionText = startYear + '/' + endYear;

        var option = document.createElement('option');

        option.value = sessionText;

        option.text = sessionText;

        select.appendChild(option);

    }

});

</script>

<script src="{{asset('dashboard/bower_components/jquery/dist/jquery.min.js')}}"></script>

<!-- Bootstrap 3.3.7 -->

<script src="{{asset('dashboard/bower_components/bootstrap/dist/js/bootstrap.min.js')}}"></script>

<!-- Select2 -->

<script src="{{asset('dashboard/bower_components/select2/dist/js/select2.full.min.js')}}"></script>

<!-- InputMask -->

<script src="{{asset('dashboard/plugins/input-mask/jquery.inputmask.js')}}"></script>

<script src="{{asset('dashboard/plugins/input-mask/jquery.inputmask.date.extensions.js')}}"></script>

<script src="{{asset('dashboard/plugins/input-mask/jquery.inputmask.extensions.js')}}"></script>

<!-- date-range-picker -->

<script src="{{asset('dashboard/bower_components/moment/min/moment.min.js')}}"></script>

<script src="{{asset('dashboard/bower_components/bootstrap-daterangepicker/daterangepicker.js')}}"></script>

<!-- bootstrap datepicker -->

<script src="{{asset('dashboard/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js')}}"></script>

<!-- bootstrap color picker -->

<script src="{{asset('dashboard/bower_components/bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js')}}"></script>

<!-- bootstrap time picker -->

<script src="{{asset('dashboard/plugins/timepicker/bootstrap-timepicker.min.js')}}"></script>

<!-- SlimScroll -->

<script src="{{asset('dashboard/bower_components/jquery-slimscroll/jquery.slimscroll.min.js')}}"></script>

<!-- iCheck 1.0.1 -->

<script src="{{asset('dashboard/plugins/iCheck/icheck.min.js')}}"></script>

<!-- FastClick -->

<script src="{{asset('dashboard/bower_components/fastclick/lib/fastclick.js')}}"></script>

<!-- AdminLTE App -->

<script src="{{asset('dashboard/dist/js/adminlte.min.js')}}"></script>

<!-- AdminLTE for demo purposes -->

<script src="{{asset('dashboard/dist/js/demo.js')}}"></script>

<!-- Page script -->

<script>

  $(function () {

    //Initialize Select2 Elements

    $('.select2').select2()



    //Datemask dd/mm/yyyy

    $('#datemask').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' })

    //Datemask2 mm/dd/yyyy

    $('#datemask2').inputmask('mm/dd/yyyy', { 'placeholder': 'mm/dd/yyyy' })

    //Money Euro

    $('[data-mask]').inputmask()



    //Date range picker

    $('#reservation').daterangepicker()

    //Date range picker with time picker

    $('#reservationtime').daterangepicker({ timePicker: true, timePickerIncrement: 30, format: 'MM/DD/YYYY h:mm A' })

    //Date range as a button

    $('#daterange-btn').daterangepicker(

      {

        ranges   : {

          'Today'       : [moment(), moment()],

          'Yesterday'   : [moment().subtract(1, 'days'), moment().subtract(1, 'days')],

          'Last 7 Days' : [moment().subtract(6, 'days'), moment()],

          'Last 30 Days': [moment().subtract(29, 'days'), moment()],

          'This Month'  : [moment().startOf('month'), moment().endOf('month')],

          'Last Month'  : [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]

        },

        startDate: moment().subtract(29, 'days'),

        endDate  : moment()

      },

      function (start, end) {

        $('#daterange-btn span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))

      }

    )



    //Date picker

    $('#datepicker').datepicker({

      autoclose: true

    })



    //iCheck for checkbox and radio inputs

    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({

      checkboxClass: 'icheckbox_minimal-blue',

      radioClass   : 'iradio_minimal-blue'

    })

    //Red color scheme for iCheck

    $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({

      checkboxClass: 'icheckbox_minimal-red',

      radioClass   : 'iradio_minimal-red'

    })

    //Flat red color scheme for iCheck

    $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({

      checkboxClass: 'icheckbox_flat-green',

      radioClass   : 'iradio_flat-green'

    })



    //Date picker

    $('#datepicker1').datepicker({

      autoclose: true

    })



    //iCheck for checkbox and radio inputs

    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({

      checkboxClass: 'icheckbox_minimal-blue',

      radioClass   : 'iradio_minimal-blue'

    })

    //Red color scheme for iCheck

    $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({

      checkboxClass: 'icheckbox_minimal-red',

      radioClass   : 'iradio_minimal-red'

    })

    //Flat red color scheme for iCheck

    $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({

      checkboxClass: 'icheckbox_flat-green',

      radioClass   : 'iradio_flat-green'

    })



    //Colorpicker

    $('.my-colorpicker1').colorpicker()

    //color picker with addon

    $('.my-colorpicker2').colorpicker()



    //Timepicker

    $('.timepicker').timepicker({

      showInputs: false

    })

  })

</script>


<script>
(function ($) {
  'use strict';
  var fields = ['question_type','programme','level','exam_type','semester','session','course'];
  var ids = ['#dq_type','#dq_programme','#dq_level','#dq_exam_type','#dq_semester','#dq_session','#dq_course'];
  var filterUrl = @json(route('admin.questions.filters'));
  var verifyUrl = @json(route('admin.questions.verify'));
  var verified = false;
  var pending = null;
  function report(message, success) {
    $('#downloadQuestionError, #downloadQuestionSuccess').hide();
    if (message) $(success ? '#downloadQuestionSuccess' : '#downloadQuestionError').text(message).show();
  }
  function resetFrom(index) {
    for (var i = index; i < ids.length; i++) {
      $(ids[i]).prop('disabled', true).empty().append($('<option>', {value:'',text:'Select ' + fields[i].replace('_',' ')}));
    }
    $('#dq_download').prop('disabled', true);
  }
  function loadNext(index) {
    resetFrom(index);
    if (index >= fields.length) {
      $('#dq_download').prop('disabled', false);
      return;
    }
    var data = {};
    for (var i = 0; i < index; i++) {
      data[fields[i]] = $(ids[i]).val();
      if (!data[fields[i]]) return;
    }
    if (pending) pending.abort();
    $(ids[index]).find('option:first').text('Loading...');
    pending = $.ajax({url:filterUrl, method:'GET',data:data,dataType:'json'})
      .done(function(response) {
        if (!response.options || !response.options.length) {
          $(ids[index]).find('option:first').text('No matching records');
          return;
        }
        $(ids[index]).find('option:first').text('Select ' + fields[index].replace('_',' '));
        $.each(response.options, function(_, value) {
          $(ids[index]).append($('<option>',{value:value,text:value}));
        });
        $(ids[index]).prop('disabled',false);
      })
      .fail(function(xhr,status) {if(status !== 'abort') report(xhr.responseJSON && xhr.responseJSON.message || 'Unable to load question filters.');});
  }
  $('#downloadQuestionsModal').on('shown.bs.modal', function() {
    $('#downloadQuestionPassword').trigger('focus');
  });
  $('#downloadQuestionsModal').on('hidden.bs.modal',function() {
    report('');
    $('#downloadQuestionPassword').val('');
    $('#downloadQuestionPasswordForm')[0].reset();
    verified = false; 
    if (pending) pending.abort();
    $('#downloadQuestionGate').show();
    $('#downloadQuestionFilters').hide();
    $('#dq_type').val('');
    resetFrom(1);
  });
  $('#downloadQuestionPasswordForm').on('submit',function(e) {
    e.preventDefault();
    report('');
    var button = $('#downloadQuestionUnlock').prop('disabled',true);
    $.ajax({url:verifyUrl,method:'POST',data:{password:$('#downloadQuestionPassword').val(),_token: @json(csrf_token())},dataType:'json'})
      .done(function() {
        verified=true;
        $('#downloadQuestionGate').hide();
        $('#downloadQuestionFilters').show();
        $('#downloadQuestionPassword').val('');
        report('Access granted. Select the question format to begin.',true);
      })
      .fail(function(xhr) {report(xhr.responseJSON && xhr.responseJSON.message || 'Password verification failed.');})
      .always(function(){button.prop('disabled',false);});
  });
  $('.dq-filter').on('change',function() {
    if (!verified) return;
    report('');
    var index = ids.indexOf('#'+this.id);
    if (index < 0) return;
    if (!$(this).val()) {resetFrom(index+1);return;}
    loadNext(index+1);
  });
})(jQuery);
</script>

</body>

</html>
