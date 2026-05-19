<select name="destination_id" class="form-control" required>
    @foreach($destinations as $dest)
        <option value="{{ $dest->id }}" {{ $hotel->destination_id == $dest->id ? 'selected' : '' }}>
            {{ $dest->name }}
        </option>
    @endforeach
</select>
