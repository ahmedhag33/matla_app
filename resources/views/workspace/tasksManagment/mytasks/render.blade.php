   @if ($taskSlug)
       <tbody>
           <tr>
               <th scope="row">{{ __('Title') }}</th>
               <td>{{ $taskDetail->title }}</td>
           </tr>
           <tr>
               <th scope="row">{{ __('Description') }}</th>
               <td>{!! $taskDetail->description !!}</td>
           </tr>
           <tr>
               <th scope="row">{{ __('Episode') }}</th>
               <td>{{ $taskDetail->episode->title . '-' . $taskDetail->episode->program->name }}</td>
           </tr>
           <tr>
               <th scope="row">{{ __('Status') }}</th>
               <td>{!! $taskDetail->status_formatted !!}</td>
           </tr>
           <tr>
               <th scope="row">{{ __('Due Date') }}</th>
               <td>{{ $taskDetail->due_at_formatted }}</td>
           </tr>
           <tr>
               <th scope="row">{{ __('Priority') }}</th>
               <td>{!! $taskDetail->priority_formatted !!}</td>
           </tr>
           <tr>
               <th scope="row">{{ __('Completed At') }}</th>
               <td>{{ $taskDetail->completed_at_formatted ?? '-' }}</td>
           </tr>
           <tr>
               <th scope="row">{{ __('Assigned To') }}</th>
               <td>{{ $taskDetail->assignee->name }}</td>
           </tr>
           <tr>
               <th scope="row">{{ __('Requirements') }}</th>
               <td>{{ $taskDetail->requirements_to_string }}</td>
           </tr>
       </tbody>
   @endif
