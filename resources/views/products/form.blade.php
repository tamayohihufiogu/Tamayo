<x-layout>
    <div class="container">
        <h1>{{ isset($product) ? 'Editar' : 'Agregar' }} producto</h1>

        <form method='POST' action={{ url('/products') }}
            class="row g-3 needs-validation" novalidate enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" value="{{ isset($product) ? $product->id : '' }}">
            <div class="col-sm-8 col-md-8 col-lg-5">
                <label for="validationCustom01" class="form-label">Producto</label>
                <input name="name" type="text"
                    class="form-control {{ $errors->has('name')? 'is-invalid' : ''}}" id="validationCustom01"
                    value="{{ old('name', $product->name ?? '') }}" required maxlength="50">
                <div class="invalid-feedback">
                    {{ isset($errors) && $errors->has('name') ? $errors->first('name') : 'Campo requerido, máx. 40 caracteres.' }}
                </div>
            </div>
            <div class="col-sm-4 col-md-4 col-lg-2">
                <label for="validationCustomUsername" class="form-label">Precio</label>
                <div class="input-group has-validation">
                    <span class="input-group-text" id="inputGroupPrepend">$</span>
                    <input name="price" type="number" min="1" step=".01" max="9999999"
                        class="form-control {{ $errors->has('price')? 'is-invalid' : ''}}"
                    value="{{ old('price', $product->price ?? '') }}"
                    id="validationCustomUsername" aria-describedby="inputGroupPrepend" required>
                    <div class="invalid-feedback">
                        {{ isset($errors) && $errors->has('price') ? $errors->first('price') : 'Capture un precio válido' }}
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-8 col-lg-5">
                <label for="validationCustom02" class="form-label">Descripción</label>
                <textarea class="form-control {{ $errors->has('description')? 'is-invalid' : ''}}" name="description" id="validationCustom02" rows="3" required
                maxlength="100">{{ old('description', $product->description ?? '') }}</textarea>
                <div class="invalid-feedback">
                    {{ isset($errors) && $errors->has('description') ? $errors->first('description') : 'Campo requerido y debe tener como máx. 100 caracteres.' }}
                </div>
            </div>

            <x-image-dropzone
                name="image"
                :current-image="isset($product) && $product->hasImage() ? $product->image_url : null"
                :current-image-alt="isset($product) ? $product->name : ''"
                :error="$errors->first('image')"
                currentimageclass="col-sm-4 col-md-5 col-lg-4"
                dropzoneclass="col-sm-8 col-md-7 col-lg-8"
                title="Arrastra tu nueva imagen aquí"
                subtitle="o haz clic para seleccionar"
                help-text="Formatos: JPG, PNG, GIF, SVG, WEBP"
                :max-size="5"
                :show-current-image="true"
                dropzone-height="200px"
            />

            <div class="col-12">
                <button class="btn btn-primary" type="submit" id="save-product-btn">
                    <span class="btn-text">Guardar Producto</span>
                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                    <span class="processing-text d-none">Procesando...</span>
                </button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary ms-2" id="cancel-btn">Cancelar</a>
            </div>
        </form>
    </div>

    @section('styles')
        {{-- Estilos de componentes --}}
        @stack('styles')
    @endsection()

    @section('js')
        <script>
            // Validación de formulario Bootstrap y prevención de doble envío
            (function() {
                'use strict';

                // Obtener todos los formularios que requieren validación
                var forms = document.querySelectorAll('.needs-validation');

                // Iterar y prevenir envío si hay campos inválidos
                Array.prototype.slice.call(forms).forEach(function(form) {
                    form.addEventListener('submit', function(event) {
                        if (!form.checkValidity()) {
                            event.preventDefault();
                            event.stopPropagation();
                            form.classList.add('was-validated');
                            return false;
                        }
                        
                        // Si el formulario es válido, procedemos con la lógica de UI
                        const submitBtn = document.getElementById('save-product-btn');
                        const cancelBtn = document.getElementById('cancel-btn');
                        const btnText = submitBtn.querySelector('.btn-text');
                        const spinner = submitBtn.querySelector('.spinner-border');
                        const processingText = submitBtn.querySelector('.processing-text');

                        // Si ya se está enviando, prevenir 
                        if (submitBtn.disabled) {
                            event.preventDefault();
                            return false;
                        }

                        // Deshabilitar botones y mostrar loading
                        submitBtn.disabled = true;
                        if(cancelBtn) cancelBtn.classList.add('disabled');
                        
                        btnText.classList.add('d-none');
                        spinner.classList.remove('d-none');
                        processingText.classList.remove('d-none');
                        
                        form.classList.add('was-validated');
                    }, false)
                })

                // Rehabilitar el botón si la página se carga desde caché (botón atrás/adelante)
                window.addEventListener('pageshow', function(event) {
                    if (event.persisted || performance.getEntriesByType("navigation")[0].type === "back_forward") {
                        const submitBtn = document.getElementById('save-product-btn');
                        const cancelBtn = document.getElementById('cancel-btn');
                        const btnText = submitBtn.querySelector('.btn-text');
                        const spinner = submitBtn.querySelector('.spinner-border');
                        const processingText = submitBtn.querySelector('.processing-text');

                        if (submitBtn) {
                            submitBtn.disabled = false;
                            if(cancelBtn) cancelBtn.classList.remove('disabled');
                            
                            btnText.classList.remove('d-none');
                            spinner.classList.add('d-none');
                            processingText.classList.add('d-none');
                        }
                    }
                });
            })()
        </script>

        {{-- Scripts de componentes --}}
        @stack('scripts')
    @endsection
</x-layout>
