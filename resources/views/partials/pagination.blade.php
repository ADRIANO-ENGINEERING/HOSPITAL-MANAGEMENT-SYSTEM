@if($data->hasPages())
<div class="d-flex justify-content-center">
  {{ $data->links('pagination::bootstrap-5') }}
</div>
@endif
