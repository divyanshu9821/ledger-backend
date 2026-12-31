const demoClientData = {
    id: 1,
    name: 'rohan',
    phoneNumber: '8787878787',
    canReceiveAnonymous: true,
    address: 'nowhere',
    cityId: 1,
    stateId: 1,
    gst: null,
    aadhar: null,
    pan: null
}

export function clientDTO(rawClientRow){
    return {
        id: rawClientRow.id,
        name: rawClientRow.name, 
        phoneNumber: rawClientRow.phoneNumber,
        canReceiveAnonymous: rawClientRow.canReceiveAnonymous,
        address: rawClientRow.address,
        cityId: rawClientRow.cityId,
        stateId: rawClientRow.stateId,
        gst: rawClientRow.gst,
        aadhar: rawClientRow.aadhar,
        pan: rawClientRow.pan
    }
}

export function createClient(name, phoneNumber, canReceiveAnonymous, address, cityId, stateId, gst = null, aadhar = null, pan = null){
    // insert into clients(name, phoneNumber, canReceiveAnonymous, address, cityId, stateId, gst, aadhar, pan) 
    // values (@name, @phoneNumber, @canReceiveAnonymous, @address, @cityId, @stateId, @gst, @aadhar, @pan)
    // return insertedClient or null (if not inserted)
    return clientDTO(demoClientData)
}
export function updateClient(clientId,  updateData){
    return clientDTO(demoClientData)
}

export function getClientById(clientId){
    // select * from clients where id = @clientId
    return clientDTO(demoClientData)
}