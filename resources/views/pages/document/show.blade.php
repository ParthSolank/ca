@extends('layouts.default')
@section('title', $document->name)

@section('content')
<div class="content-wrapper">
	<section class="content-header">
      <h1>{{ $document->name }}</h1>
	  <div class="breadcrumb">
        <a href="{{ route('document.index') }}" class="btn btn-xs btn-danger"><i class="fa fa-arrow-circle-left"></i> Back</a>
      </div>
    </section>
<section class="content">
	<div class="row">
		<div class="col-xs-12">
			<div class="box box-danger">
				<div class="box-body">
					<table class="table table-hover table-bordered">
						<tbody>
						<tr>
							<th>Name</th>
							<th>Type</th>
							<th>User</th>
							<th>Created At</th>
							<th>Updated At</th>
						</tr>
						<tr>
							<td>{{ $document->name }}</td>
							<td>{{ $document->document_type }}</td>
							<td>{{ $document->user->name }}</td>
							<td>{{ $document->created_at }}</td>
							<td>{{ $document->updated_at }}</td>
						</tr>
					  </tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	@if($document->files->isNotEmpty())
	<div class="row ca-docs">
		<div class="col-xs-12">
			<div class="box box-default">
				<div class="box-body">
					@foreach ($document->files as $file)
						<div class="col-lg-2 col-xs-6">
							<div class="doc-file">
								<a href="{{ url('storage/' . $file->file_name) }}" target="_blank">
									@if(File::extension($file->file_name) == 'pdf') 
										<img src="{{ url('/dist/img/doc-icon.png') }}" class="img-responsive"/>
									@else
										<img src="{{ url('storage/' . $file->file_name) }}" class="img-responsive"/>
									@endif
								</a>
								<a href="{{ url('storage/' . $file->file_name) }}" class="btn btn-success btn-xs" target="_blank"><i class="fa fa-thumbs-o-up"></i> View</a>
							</div>
						</div>
					@endforeach
				</div>
			</div>
		</div>
	</div>
	@endif
	
	<div class="row">
		<div class="col-lg-12">
          <div class="box box-warning direct-chat direct-chat-warning">
            <div class="box-header with-border">
              <h3 class="box-title">Chat</h3>
            </div>
			{!! Form::open(array('method'=>'POST', 'id' => 'form-chat')) !!}
				<div class="box-body">
					<div class="direct-chat-messages">
                
                <div class="direct-chat-msg">
                  <div class="direct-chat-info clearfix">
                    <span class="direct-chat-name pull-left">Alexander Pierce</span>
                    <span class="direct-chat-timestamp pull-right">23 Jan 2:00 pm</span>
                  </div>
                 
                  <img class="direct-chat-img" src="{{ url('/dist/img/user-chat.png') }}" alt="User Image">
                  <div class="direct-chat-text">
                    Is this template really for free? That's unbelievable!
                  </div>
                 
                </div>
                
                <div class="direct-chat-msg right">
                  <div class="direct-chat-info clearfix">
                    <span class="direct-chat-name pull-right">Sarah Bullock</span>
                    <span class="direct-chat-timestamp pull-left">23 Jan 2:05 pm</span>
                  </div>
                 
                  <img class="direct-chat-img" src="{{ url('/dist/img/admin-chat.png') }}" alt="Message User Image">
                  <div class="direct-chat-text">
                    You better believe it!
                  </div>
                </div>
              </div>
				</div>
				<div class="box-footer">
					<div class="form-group">
						{!! Form::textarea('message', null, array('placeholder' => 'Message','class' => 'form-control', 'required' => 'required', 'rows' => 3, 'id' => 'message')) !!}
					</div>
					<button type="submit" class="btn btn-primary" id="button-submit"><i class="fa fa-envelope-o"></i> Send</button>
				</div>
			{!! Form::close() !!}
            </div>
          </div>
        </div>
	</div>
	</section>
</div>
@endsection

@section('scripts')
<meta name="csrf-token" content="{{ csrf_token() }}">
<script type="text/javascript">
$(function() {
	 $.ajaxSetup({
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		}
	});
	
	$('#form-chat').submit(function(e) {
		e.preventDefault();
		btn = $('#button-submit');
		$.ajax({
			url: "{{ route('chat.store', ['document' => $document->id]) }}",
			type: 'POST',
			data: $(this).serialize(),
			dataType: 'json',
			beforeSend: function() {
				btn.button('loading');
			},
			success: function(json) {
				$('.error-form-input').remove();
				btn.button('reset');
				if(json.errors){
					for (var input in json.errors) {
						var element = $('#' + input);
						$(element).after('<div class="text-danger error-form-input"><b>' + json['errors'][input] + '</b></div>');
					}
				} else if(json.success){
					$('#form-chat #message').val('');
				}
			}
		});
	});
	
	function chat(){
		$.ajax({
			url: "{{ route('chat.store', ['document' => $document->id]) }}",
			type: 'GET',
			dataType: 'json',
			success: function(json) {
				if(json.success){
					
				}
			},
			complete: function() {
				setTimeout(chat, 5000);
			}
		});
	}
	
	chat();
});
</script>
@endsection