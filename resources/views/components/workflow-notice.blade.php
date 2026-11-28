@props(['notice'])

<div class="privacy-notice">
    <p class="pre-line">{{ $notice }}</p>
    <label class="check-field" for="privacy">
        <input id="privacy" name="privacy" type="checkbox" value="1" required
            @error('privacy') aria-invalid="true" aria-describedby="privacy-error" @enderror>
        <span>I have read the privacy notice and agree to the school using these details to respond.</span>
    </label>
    @error('privacy')<p class="field-error" id="privacy-error">{{ $message }}</p>@enderror
</div>
