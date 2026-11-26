@extends('master')

@section('abc')
	<h1>Project Tasks</h1>

	<ul>
		@forelse ($tasks as $task)
			<li>
				<strong>{{ $task->title }}</strong>
				@if (!empty($task->description))
					— {{ $task->description }}
				@endif
			</li>
		@empty
			<li>No tasks found.</li>
		@endforelse
	</ul>
@endsection
