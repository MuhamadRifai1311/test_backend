<dialog id="{{ $id }}" class="modal">
  <div class="modal-box">
    <h3 class="text-lg font-bold">{{ $title }}</h3>
    <div class="py-4">
      {{ $slot }}
    </div>
    <div class="modal-action">
      <form method="dialog">
        <button class="btn">Close</button>
      </form>
    </div>
  </div>
</dialog>
