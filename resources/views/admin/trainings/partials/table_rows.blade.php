@forelse($trainings as $training)
<tr>
    <td><code>{{ $training->code }}</code></td>
    <td><strong>{{ $training->title }}</strong></td>
    <td>{{ $training->duration_hours }} ساعت</td>
    <td>{{ $training->pass_score }}</td>
    <td>
        @if($training->level_id)
            <span class="badge-assign">سطح: {{ $training->level->title ?? '-' }}</span>
        @endif
        @if($training->position_id)
            <span class="badge-assign">سمت: {{ $training->position->title ?? '-' }}</span>
        @endif
        @if($training->department_id)
            <span class="badge-assign">بخش: {{ $training->department->name ?? '-' }}</span>
        @endif
        @if(!$training->level_id && !$training->position_id && !$training->department_id)
            <span class="text-muted">عمومی</span>
        @endif
    </td>
    <td>
        @if($training->is_active)
            <span class="badge-active">فعال</span>
        @else
            <span class="badge-inactive">غیرفعال</span>
        @endif
    </td>
    <td>
        @if(auth()->user()->role->slug != 'viewer')
            <a href="{{ route('admin.trainings.edit', $training) }}" class="btn-action btn-edit">ویرایش</a>
            
            <form action="{{ route('admin.trainings.destroy', $training) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('آیا از حذف این آموزش اطمینان دارید؟')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-action btn-delete">
                    <i class="fas fa-trash"></i> حذف
                </button>
            </form>
        @else
            <span class="text-muted">دسترسی ندارید</span>
        @endif
    </td>
</tr>
@empty
<tr>
    <td colspan="7" class="text-muted py-4 text-center">هیچ آموزشی یافت نشد</td>
</tr>
@endforelse