class api_1 {
    async conciliacion_1(dataUrl) {
        try {
            const data = await fetch('conciliacion/filtro_1?' + dataUrl);
            const response = await data.json()
            return response;
        } catch (error) {
            // console.log(error);
            notif('error', 'Error de Conexión');
        }
    }
    async dataFact_1(id) {
        try {
            const data = await fetch('query_fatData?FN=' + id);
            const response = await data.json()
            return response;
        } catch (error) {
            // console.log(error);
            notif('error', 'Error de Conexión');
        }
    }
}