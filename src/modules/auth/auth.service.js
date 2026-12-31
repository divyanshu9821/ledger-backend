import { sendOtpviaSms } from "../../externalApis/sms.js";
import { fetchUser, userDTO } from "../users/users.repo.js";
import { setOtp } from "./auth.repo.js";

export function sendOtp(phoneNumber) {
    const otp = Math.floor(Math.random() * (9999))
    if (setOtp(phoneNumber, otp)) sendOtpviaSms(phoneNumber, otp)
    else throw new Error('user not found')
}

export function validateOtpAndReturnUserModel(phoneNumber, otp) {
    const user = fetchUser(phoneNumber)
    if(!user) throw new Error('user not found')
    if (user.otp != otp) throw new Error('otp Missmatched')
    return userDTO(user)
}