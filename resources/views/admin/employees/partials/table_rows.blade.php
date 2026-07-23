@forelse($employees as $employee)
<tr>
    <td><img src="{{ $employee->photo_url }}" alt="avatar" class="avatar-table"></td>
    <td>
        <strong>{{ $employee->full_name }}</strong>
        <small class="text-muted d-block" style="font-size: 0.7rem;">
            <i class="fas fa-factory"></i> {{ $employee->factory->name ?? '---' }}
        </small>
    </td>
    <td>{{ $employee->personnel_code }}</td>
    <td>
        @php
            $deptColor = $employee->department->color_code ?? '#6b7280';
            // تعیین رنگ متن بر اساس رنگ پس‌زمینه
            $lightColors = ['#F4F410', '#9CF595', '#D0CECE', '#FFB9FF', '#8DB4E2', '#F4B084', '#FF9900'];
            $textColor = in_array($deptColor, $lightColors) ? '#000000' : '#ffffff';
        @endphp
        <span class="badge-department" style="background-color: {{ $deptColor }}; color: {{ $textColor }}; padding: 0.25rem 0.7rem; border-radius: 8px; font-size: 0.7rem; display: inline-block;">
            {{ $employee->department->name ?? 'نامشخص' }}
        </span>
    </td>
    <td>
        @php
            $levelColor = $employee->currentLevel->color_code ?? '#6b7280';
            $levelNumber = $employee->currentLevel->level_number ?? 1;
            $levelTextColor = ($levelNumber >= 5 || $levelColor == '#000000') ? '#ffffff' : '#000000';
        @endphp
        <span class="badge-level" style="background-color: {{ $levelColor }}; color: {{ $levelTextColor }}; padding: 0.25rem 0.7rem; border-radius: 8px; font-size: 0.7rem; display: inline-block;">
            {{ $employee->currentLevel->title ?? 'نامشخص' }}
        </span>
    </td>
    <td class="star-rating">
        @php
            $totalStars = $employee->total_stars ?? 1;
        @endphp
        @for($i = 1; $i <= 6; $i++)
            @if($i <= $totalStars)
                <i class="fas fa-star" style="color: #fbbf24;"></i>
            @else
                <i class="far fa-star" style="color: #e5e7eb;"></i>
            @endif
        @endfor
        <span class="text-muted small d-block">({{ $totalStars }}/6)</span>
    </td>
    <td>
        <a href="{{ route('admin.employees.show', $employee) }}" class="btn-view">جزئیات</a>
        <a href="{{ route('admin.employees.edit', $employee) }}" class="btn-edit">ویرایش</a>
        <button type="button" class="btn-delete" onclick="deleteEmployee({{ $employee->id }})">حذف</button>
        
        <form id="delete-form-{{ $employee->id }}" action="{{ route('admin.employees.destroy', $employee) }}" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
    </td>
</tr>
@empty
<tr>
    <td colspan="7" class="text-muted py-5 text-center">
        <i class="fas fa-users-slash fa-2x mb-2 d-block"></i>هیچ پرسنلی یافت نشد
    </td>
</tr>
@endforelse

<script>
function deleteEmployee(id) {
    if(confirm('آیا از حذف این پرسنل اطمینان دارید؟')) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>