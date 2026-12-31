const demoUserData = {
    id: 101, canManageClients: true, canManageTransactions: true, phoneNumber: '9876587654', otp: 1234
}

export function userDTO(rawUserRow) {
    return {
        id: rawUserRow.id,
        canManageClients: rawUserRow.canManageClients,
        canManageTransactions: rawUserRow.canManageTransactions,
        phoneNumber: rawUserRow.phoneNumber,
    }
}

function fetchUserByUserId(userId) {
    // select * from users where userId = @userId
    return demoUserData
}

function fetchUserByPhoneNumber(phoneNumber) {
    // select * from users where phoneNumber = @phoneNumber
    return demoUserData
}

export function fetchUser(userId, phoneNumber) {
    return (userId)
        ? fetchUserByUserId(userId)
        : fetchUserByPhoneNumber(phoneNumber)
}