let loading;

export function loadModelViewer() {
    if (customElements.get('model-viewer')) return Promise.resolve();
    if (loading) return loading;

    // Configure the decoder before the viewer module evaluates.
    window.ModelViewerElement = window.ModelViewerElement || {};
    window.ModelViewerElement.meshoptDecoderLocation = document.querySelector('meta[name="meshopt-decoder"]').content;

    loading = new Promise((resolve, reject) => {
        const script = document.createElement('script');
        script.type = 'module';
        script.src = 'https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js';
        script.dataset.modelViewerLoader = '';
        script.onload = () => {
            if (customElements.get('model-viewer')) resolve();
            else fail();
        };
        const fail = () => {
            script.remove();
            loading = undefined;
            reject(new Error('Unable to load model-viewer'));
        };
        script.onerror = fail;
        document.head.append(script);
    });

    return loading;
}
