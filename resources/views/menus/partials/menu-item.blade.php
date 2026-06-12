@foreach($menus as $menu)
<tr>
    <td style="display: flex;align-items: baseline;">
        @if($menu->children->count())
        <button class="btn btn-primary btn-sm toggle-menu" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $menu->id }}" aria-expanded="false">
            <i class="fas fa-plus"></i> 
        </button>
        <a href="{{ route('menus.view-contents', $menu->id) }}" title="View Indv Contents">{{ $menu->name }}</a>
        @else
        <a href="{{ route('menus.view-contents', $menu->id) }}" title="View Indv Contents">{{ $menu->name }}</a>
        @endif
    </td>
    <td>
        @if (!empty($menu->slug))
        {{ $menu->slug }}
        @else
        NA
        @endif
    </td>
    <td title="{{ strip_tags($menu->description) }}">
        @if (!empty($menu->description))
        @php $menu->description = \Illuminate\Support\Str::limit($menu->description, $limit = 150, $end = '...') @endphp
        {!! $menu->description !!}
        @else
        NA
        @endif
    </td>
    <td>
        @if (!empty($menu->image) && file_exists(public_path($menu->image)))
        <img src="{{ asset($menu->image) }}" width="150" height="50">
        @else
        NA
        @endif
    </td>
    <td>
        @if (!empty($menu->order))
        {{ $menu->order }}
        @else
        NA
        @endif
    </td>
    <td>
        <div class="form-button-action" style="align-items: baseline;">
            <a href="{{ route('menus.contents', $menu->id) }}" class="btn btn-sm btn-outline-primary" title="Enter Indv Contents">
                <i class="fa fa-indent"></i>
            </a> &nbsp;

            <a href="{{ route('menus.edit', $menu->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                <i class="fa fa-edit"></i>
            </a> &nbsp;
            <form action="{{ route('menus.destroy', $menu->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this menu?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete">
                    <i class="fa fa-times"></i>
                </button>
            </form>
        </div>
    </td>
</tr>

@if($menu->children->count())
<tr class="collapse" id="collapse-{{ $menu->id }}">
    <td colspan="5" class="p-0">
        <table class="display table table-striped table-hover">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Description</th>
                    <th>Image</th>
                    <th>Order</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @include('menus.partials.menu-item', ['menus' => $menu->children, 'level' => $level + 1])
            </tbody>
        </table>
    </td>
</tr>
@endif
@endforeach