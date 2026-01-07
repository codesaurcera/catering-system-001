
<div class="alert alert-{{ $type }} d-flex align-items-center alert-dismissible fade show p-2" role="alert">
    <span> 
    <i class="fa-solid fa-triangle-exclamation"></i>
    </span>
    <div class="ms-2"> <!-- Add margin to the left for spacing -->
        <ul class="m-0"> <!-- Remove default margin from the ul -->
            @foreach($data['errors'] as $field => $messages)
                @foreach($messages as $message)
                    <li>{{ $message }}</li>
                @endforeach
            @endforeach
        </ul>
       
    </div>
    <button type="button" class="btn-close p-2 " data-bs-dismiss="alert" aria-label="Close"></button>
</div>