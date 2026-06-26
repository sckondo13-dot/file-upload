import Alpine from 'alpinejs';
import * as bootstrap from 'bootstrap';
import Dropzone from 'dropzone';

window.Alpine = Alpine;
window.bootstrap = bootstrap;

Alpine.start();

document.addEventListener(
    'DOMContentLoaded',
    () => {

        const dropzoneElement =
            document.getElementById('dropzone');

        if (!dropzoneElement) {
            return;
        }

        Dropzone.autoDiscover = false;

        const myDropzone = new Dropzone(
            '#dropzone',
            {
                url: '#',
                autoProcessQueue: false,
                uploadMultiple: true,
                parallelUploads: 100,
                addRemoveLinks: true,
                dictDefaultMessage:
                    'ファイルをドラッグ＆ドロップ<br>またはクリックして選択'
            }
        );

        const form =
            document.getElementById('uploadForm');

        form.addEventListener(
            'submit',
            function () {

                const input =
                    document.createElement('input');

                input.type = 'file';
                input.name = 'files[]';
                input.multiple = true;

                const dataTransfer =
                    new DataTransfer();

                myDropzone.files.forEach(file => {
                    dataTransfer.items.add(file);
                });

                input.files =
                    dataTransfer.files;

                input.hidden = true;

                this.appendChild(input);
            }
        );
    }
);