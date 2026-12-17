<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Tcb\V20180608\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 认证配置对象
 *
 * @method boolean getCustomOauthEnabled() 获取<p>启用自定义OAuth Provider</p>
 * @method void setCustomOauthEnabled(boolean $CustomOauthEnabled) 设置<p>启用自定义OAuth Provider</p>
 * @method boolean getDisableSignup() 获取<p>关闭注册</p>
 * @method void setDisableSignup(boolean $DisableSignup) 设置<p>关闭注册</p>
 * @method boolean getExternalAnonymousUsersEnabled() 获取<p>允许匿名用户</p>
 * @method void setExternalAnonymousUsersEnabled(boolean $ExternalAnonymousUsersEnabled) 设置<p>允许匿名用户</p>
 * @method string getExternalAppleAdditionalClientIds() 获取<p>Apple 附加client id。<br>在主 Client ID 之外，追加该 provider 可接受的其他 Client ID，用于 id_token 的 aud 校验白名单。仅 grant_type=id_token 登录（原生 SDK 登录）；授权码流程只用主 Client ID。<br>使用场景：<br>Apple 的 Web 登录用 Services ID，iOS/macOS 原生「Sign in with Apple」用 App Bundle ID，两者 ID 不同，都需被接受。</p>
 * @method void setExternalAppleAdditionalClientIds(string $ExternalAppleAdditionalClientIds) 设置<p>Apple 附加client id。<br>在主 Client ID 之外，追加该 provider 可接受的其他 Client ID，用于 id_token 的 aud 校验白名单。仅 grant_type=id_token 登录（原生 SDK 登录）；授权码流程只用主 Client ID。<br>使用场景：<br>Apple 的 Web 登录用 Services ID，iOS/macOS 原生「Sign in with Apple」用 App Bundle ID，两者 ID 不同，都需被接受。</p>
 * @method string getExternalAppleClientId() 获取<p>apple OAuth client id</p>
 * @method void setExternalAppleClientId(string $ExternalAppleClientId) 设置<p>apple OAuth client id</p>
 * @method boolean getExternalAppleEnabled() 获取<p>apple 启用开关</p>
 * @method void setExternalAppleEnabled(boolean $ExternalAppleEnabled) 设置<p>apple 启用开关</p>
 * @method string getExternalAppleSecret() 获取<p>apple OAuth client secret(敏感)</p>
 * @method void setExternalAppleSecret(string $ExternalAppleSecret) 设置<p>apple OAuth client secret(敏感)</p>
 * @method boolean getExternalEmailEnabled() 获取<p>启用邮箱登录</p>
 * @method void setExternalEmailEnabled(boolean $ExternalEmailEnabled) 设置<p>启用邮箱登录</p>
 * @method boolean getExternalEmailMagicLinkEnabled() 获取<p>启用邮箱MagicLink</p>
 * @method void setExternalEmailMagicLinkEnabled(boolean $ExternalEmailMagicLinkEnabled) 设置<p>启用邮箱MagicLink</p>
 * @method string getExternalGithubClientId() 获取<p>github OAuth client id</p>
 * @method void setExternalGithubClientId(string $ExternalGithubClientId) 设置<p>github OAuth client id</p>
 * @method boolean getExternalGithubEnabled() 获取<p>github 启用开关</p>
 * @method void setExternalGithubEnabled(boolean $ExternalGithubEnabled) 设置<p>github 启用开关</p>
 * @method string getExternalGithubSecret() 获取<p>github OAuth client secret(敏感)</p>
 * @method void setExternalGithubSecret(string $ExternalGithubSecret) 设置<p>github OAuth client secret(敏感)</p>
 * @method boolean getExternalPhoneEnabled() 获取<p>启用手机号登录</p>
 * @method void setExternalPhoneEnabled(boolean $ExternalPhoneEnabled) 设置<p>启用手机号登录</p>
 * @method string getExternalRedirectUrl() 获取<p>OAuth默认回调URL</p>
 * @method void setExternalRedirectUrl(string $ExternalRedirectUrl) 设置<p>OAuth默认回调URL</p>
 * @method integer getJwtExp() 获取<p>JWT过期时间(秒)</p>
 * @method void setJwtExp(integer $JwtExp) 设置<p>JWT过期时间(秒)</p>
 * @method boolean getMailerAllowUnverifiedEmailSignIns() 获取<p>允许未验证邮箱登录</p>
 * @method void setMailerAllowUnverifiedEmailSignIns(boolean $MailerAllowUnverifiedEmailSignIns) 设置<p>允许未验证邮箱登录</p>
 * @method boolean getMailerAUTOCONFIRM() 获取<p>免邮箱验证</p>
 * @method void setMailerAUTOCONFIRM(boolean $MailerAUTOCONFIRM) 设置<p>免邮箱验证</p>
 * @method integer getMailerOtpExp() 获取<p>邮件OTP过期(秒)</p>
 * @method void setMailerOtpExp(integer $MailerOtpExp) 设置<p>邮件OTP过期(秒)</p>
 * @method integer getMailerOtpLength() 获取<p>邮件OTP长度</p>
 * @method void setMailerOtpLength(integer $MailerOtpLength) 设置<p>邮件OTP长度</p>
 * @method boolean getMailerSecureEmailChangeEnabled() 获取<p>安全邮箱变更</p>
 * @method void setMailerSecureEmailChangeEnabled(boolean $MailerSecureEmailChangeEnabled) 设置<p>安全邮箱变更</p>
 * @method string getMailerSubjectsConfirmation() 获取<p>确认邮件主题</p>
 * @method void setMailerSubjectsConfirmation(string $MailerSubjectsConfirmation) 设置<p>确认邮件主题</p>
 * @method string getMailerSubjectsEmailChange() 获取<p>邮箱变更邮件主题</p>
 * @method void setMailerSubjectsEmailChange(string $MailerSubjectsEmailChange) 设置<p>邮箱变更邮件主题</p>
 * @method string getMailerSubjectsInvite() 获取<p>邀请邮件主题</p>
 * @method void setMailerSubjectsInvite(string $MailerSubjectsInvite) 设置<p>邀请邮件主题</p>
 * @method string getMailerSubjectsMagicLink() 获取<p>魔法链接邮件主题</p>
 * @method void setMailerSubjectsMagicLink(string $MailerSubjectsMagicLink) 设置<p>魔法链接邮件主题</p>
 * @method string getMailerSubjectsREAUTHENTICATION() 获取<p>重认证邮件主题</p>
 * @method void setMailerSubjectsREAUTHENTICATION(string $MailerSubjectsREAUTHENTICATION) 设置<p>重认证邮件主题</p>
 * @method string getMailerSubjectsRecovery() 获取<p>密码恢复邮件主题</p>
 * @method void setMailerSubjectsRecovery(string $MailerSubjectsRecovery) 设置<p>密码恢复邮件主题</p>
 * @method string getMailerSubjectsPasswordChangedNotification() 获取<p>密码已变更通知邮件主题</p>
 * @method void setMailerSubjectsPasswordChangedNotification(string $MailerSubjectsPasswordChangedNotification) 设置<p>密码已变更通知邮件主题</p>
 * @method string getMailerSubjectsEmailChangedNotification() 获取<p>邮箱已变更通知邮件主题</p>
 * @method void setMailerSubjectsEmailChangedNotification(string $MailerSubjectsEmailChangedNotification) 设置<p>邮箱已变更通知邮件主题</p>
 * @method string getMailerSubjectsPhoneChangedNotification() 获取<p>手机号已变更通知邮件主题</p>
 * @method void setMailerSubjectsPhoneChangedNotification(string $MailerSubjectsPhoneChangedNotification) 设置<p>手机号已变更通知邮件主题</p>
 * @method string getMailerSubjectsIdentityLinkedNotification() 获取<p>身份已绑定通知邮件主题</p>
 * @method void setMailerSubjectsIdentityLinkedNotification(string $MailerSubjectsIdentityLinkedNotification) 设置<p>身份已绑定通知邮件主题</p>
 * @method string getMailerSubjectsIdentityUnLinkedNotification() 获取<p>身份已解绑通知邮件主题</p>
 * @method void setMailerSubjectsIdentityUnLinkedNotification(string $MailerSubjectsIdentityUnLinkedNotification) 设置<p>身份已解绑通知邮件主题</p>
 * @method string getMailerSubjectsMfaFactorEnrolledNotification() 获取<p>MFA因子已绑定通知邮件主题</p>
 * @method void setMailerSubjectsMfaFactorEnrolledNotification(string $MailerSubjectsMfaFactorEnrolledNotification) 设置<p>MFA因子已绑定通知邮件主题</p>
 * @method string getMailerSubjectsMfaFactorUnEnrolledNotification() 获取<p>MFA因子已解绑通知邮件主题</p>
 * @method void setMailerSubjectsMfaFactorUnEnrolledNotification(string $MailerSubjectsMfaFactorUnEnrolledNotification) 设置<p>MFA因子已解绑通知邮件主题</p>
 * @method string getMailerTemplatesConfirmationContent() 获取<p>确认邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_CONFIRMATION_CONTENT;非空时直接作邮件正文)</p>
 * @method void setMailerTemplatesConfirmationContent(string $MailerTemplatesConfirmationContent) 设置<p>确认邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_CONFIRMATION_CONTENT;非空时直接作邮件正文)</p>
 * @method string getMailerTemplatesEmailChangeContent() 获取<p>邮箱变更邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_EMAIL_CHANGE_CONTENT;非空时直接作邮件正文)</p>
 * @method void setMailerTemplatesEmailChangeContent(string $MailerTemplatesEmailChangeContent) 设置<p>邮箱变更邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_EMAIL_CHANGE_CONTENT;非空时直接作邮件正文)</p>
 * @method string getMailerTemplatesInviteContent() 获取<p>邀请邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_INVITE_CONTENT;非空时直接作邮件正文)</p>
 * @method void setMailerTemplatesInviteContent(string $MailerTemplatesInviteContent) 设置<p>邀请邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_INVITE_CONTENT;非空时直接作邮件正文)</p>
 * @method string getMailerTemplatesMagicLinkContent() 获取<p>魔法链接邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_MAGIC_LINK_CONTENT;非空时直接作邮件正文)</p>
 * @method void setMailerTemplatesMagicLinkContent(string $MailerTemplatesMagicLinkContent) 设置<p>魔法链接邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_MAGIC_LINK_CONTENT;非空时直接作邮件正文)</p>
 * @method string getMailerTemplatesREAUTHENTICATIONContent() 获取<p>重认证邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_REAUTHENTICATION_CONTENT;非空时直接作邮件正文)</p>
 * @method void setMailerTemplatesREAUTHENTICATIONContent(string $MailerTemplatesREAUTHENTICATIONContent) 设置<p>重认证邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_REAUTHENTICATION_CONTENT;非空时直接作邮件正文)</p>
 * @method string getMailerTemplatesRecoveryContent() 获取<p>密码恢复邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_RECOVERY_CONTENT;非空时直接作邮件正文)</p>
 * @method void setMailerTemplatesRecoveryContent(string $MailerTemplatesRecoveryContent) 设置<p>密码恢复邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_RECOVERY_CONTENT;非空时直接作邮件正文)</p>
 * @method string getMailerTemplatesPasswordChangedNotificationContent() 获取<p>密码已变更通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_PASSWORD_CHANGED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
 * @method void setMailerTemplatesPasswordChangedNotificationContent(string $MailerTemplatesPasswordChangedNotificationContent) 设置<p>密码已变更通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_PASSWORD_CHANGED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
 * @method string getMailerTemplatesEmailChangedNotificationContent() 获取<p>邮箱已变更通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_EMAIL_CHANGED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
 * @method void setMailerTemplatesEmailChangedNotificationContent(string $MailerTemplatesEmailChangedNotificationContent) 设置<p>邮箱已变更通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_EMAIL_CHANGED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
 * @method string getMailerTemplatesPhoneChangedNotificationContent() 获取<p>手机号已变更通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_PHONE_CHANGED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
 * @method void setMailerTemplatesPhoneChangedNotificationContent(string $MailerTemplatesPhoneChangedNotificationContent) 设置<p>手机号已变更通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_PHONE_CHANGED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
 * @method string getMailerTemplatesIdentityLinkedNotificationContent() 获取<p>身份已绑定通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_IDENTITY_LINKED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
 * @method void setMailerTemplatesIdentityLinkedNotificationContent(string $MailerTemplatesIdentityLinkedNotificationContent) 设置<p>身份已绑定通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_IDENTITY_LINKED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
 * @method string getMailerTemplatesIdentityUnLinkedNotificationContent() 获取<p>身份已解绑通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_IDENTITY_UNLINKED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
 * @method void setMailerTemplatesIdentityUnLinkedNotificationContent(string $MailerTemplatesIdentityUnLinkedNotificationContent) 设置<p>身份已解绑通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_IDENTITY_UNLINKED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
 * @method string getMailerTemplatesMfaFactorEnrolledNotificationContent() 获取<p>MFA因子已绑定通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_MFA_FACTOR_ENROLLED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
 * @method void setMailerTemplatesMfaFactorEnrolledNotificationContent(string $MailerTemplatesMfaFactorEnrolledNotificationContent) 设置<p>MFA因子已绑定通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_MFA_FACTOR_ENROLLED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
 * @method string getMailerTemplatesMfaFactorUnEnrolledNotificationContent() 获取<p>MFA因子已解绑通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_MFA_FACTOR_UNENROLLED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
 * @method void setMailerTemplatesMfaFactorUnEnrolledNotificationContent(string $MailerTemplatesMfaFactorUnEnrolledNotificationContent) 设置<p>MFA因子已解绑通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_MFA_FACTOR_UNENROLLED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
 * @method boolean getMailerNotificationsPasswordChangedEnabled() 获取<p>启用密码已变更通知邮件(对齐Supabase MAILER_NOTIFICATIONS_PASSWORD_CHANGED_ENABLED)</p>
 * @method void setMailerNotificationsPasswordChangedEnabled(boolean $MailerNotificationsPasswordChangedEnabled) 设置<p>启用密码已变更通知邮件(对齐Supabase MAILER_NOTIFICATIONS_PASSWORD_CHANGED_ENABLED)</p>
 * @method boolean getMailerNotificationsEmailChangedEnabled() 获取<p>启用邮箱已变更通知邮件(对齐Supabase MAILER_NOTIFICATIONS_EMAIL_CHANGED_ENABLED)</p>
 * @method void setMailerNotificationsEmailChangedEnabled(boolean $MailerNotificationsEmailChangedEnabled) 设置<p>启用邮箱已变更通知邮件(对齐Supabase MAILER_NOTIFICATIONS_EMAIL_CHANGED_ENABLED)</p>
 * @method boolean getMailerNotificationsPhoneChangedEnabled() 获取<p>启用手机号已变更通知邮件(对齐Supabase MAILER_NOTIFICATIONS_PHONE_CHANGED_ENABLED)</p>
 * @method void setMailerNotificationsPhoneChangedEnabled(boolean $MailerNotificationsPhoneChangedEnabled) 设置<p>启用手机号已变更通知邮件(对齐Supabase MAILER_NOTIFICATIONS_PHONE_CHANGED_ENABLED)</p>
 * @method boolean getMailerNotificationsIdentityLinkedEnabled() 获取<p>启用身份已绑定通知邮件(对齐Supabase MAILER_NOTIFICATIONS_IDENTITY_LINKED_ENABLED)</p>
 * @method void setMailerNotificationsIdentityLinkedEnabled(boolean $MailerNotificationsIdentityLinkedEnabled) 设置<p>启用身份已绑定通知邮件(对齐Supabase MAILER_NOTIFICATIONS_IDENTITY_LINKED_ENABLED)</p>
 * @method boolean getMailerNotificationsIdentityUnLinkedEnabled() 获取<p>启用身份已解绑通知邮件(对齐Supabase MAILER_NOTIFICATIONS_IDENTITY_UNLINKED_ENABLED)</p>
 * @method void setMailerNotificationsIdentityUnLinkedEnabled(boolean $MailerNotificationsIdentityUnLinkedEnabled) 设置<p>启用身份已解绑通知邮件(对齐Supabase MAILER_NOTIFICATIONS_IDENTITY_UNLINKED_ENABLED)</p>
 * @method boolean getMailerNotificationsMfaFactorEnrolledEnabled() 获取<p>启用MFA因子已绑定通知邮件(对齐Supabase MAILER_NOTIFICATIONS_MFA_FACTOR_ENROLLED_ENABLED)</p>
 * @method void setMailerNotificationsMfaFactorEnrolledEnabled(boolean $MailerNotificationsMfaFactorEnrolledEnabled) 设置<p>启用MFA因子已绑定通知邮件(对齐Supabase MAILER_NOTIFICATIONS_MFA_FACTOR_ENROLLED_ENABLED)</p>
 * @method boolean getMailerNotificationsMfaFactorUnEnrolledEnabled() 获取<p>启用MFA因子已解绑通知邮件(对齐Supabase MAILER_NOTIFICATIONS_MFA_FACTOR_UNENROLLED_ENABLED)</p>
 * @method void setMailerNotificationsMfaFactorUnEnrolledEnabled(boolean $MailerNotificationsMfaFactorUnEnrolledEnabled) 设置<p>启用MFA因子已解绑通知邮件(对齐Supabase MAILER_NOTIFICATIONS_MFA_FACTOR_UNENROLLED_ENABLED)</p>
 * @method string getMailerUrlPathsConfirmation() 获取<p>确认邮件回跳URL相对路径</p>
 * @method void setMailerUrlPathsConfirmation(string $MailerUrlPathsConfirmation) 设置<p>确认邮件回跳URL相对路径</p>
 * @method string getMailerUrlPathsEmailChange() 获取<p>邮箱变更邮件回跳URL相对路径</p>
 * @method void setMailerUrlPathsEmailChange(string $MailerUrlPathsEmailChange) 设置<p>邮箱变更邮件回跳URL相对路径</p>
 * @method string getMailerUrlPathsInvite() 获取<p>邀请邮件回跳URL相对路径</p>
 * @method void setMailerUrlPathsInvite(string $MailerUrlPathsInvite) 设置<p>邀请邮件回跳URL相对路径</p>
 * @method string getMailerUrlPathsRecovery() 获取<p>密码恢复邮件回跳URL相对路径</p>
 * @method void setMailerUrlPathsRecovery(string $MailerUrlPathsRecovery) 设置<p>密码恢复邮件回跳URL相对路径</p>
 * @method integer getPasswordMinLength() 获取<p>密码最短长度</p>
 * @method void setPasswordMinLength(integer $PasswordMinLength) 设置<p>密码最短长度</p>
 * @method string getPasswordRequiredCharacters() 获取<p>密码必需字符类别</p>
 * @method void setPasswordRequiredCharacters(string $PasswordRequiredCharacters) 设置<p>密码必需字符类别</p>
 * @method integer getRateLimitAnonymousUsers() 获取<p>匿名用户请求上限</p>
 * @method void setRateLimitAnonymousUsers(integer $RateLimitAnonymousUsers) 设置<p>匿名用户请求上限</p>
 * @method integer getRateLimitEmailSent() 获取<p>每小时发信上限</p>
 * @method void setRateLimitEmailSent(integer $RateLimitEmailSent) 设置<p>每小时发信上限</p>
 * @method integer getRateLimitOtp() 获取<p>每小时OTP上限</p>
 * @method void setRateLimitOtp(integer $RateLimitOtp) 设置<p>每小时OTP上限</p>
 * @method integer getRateLimitSmsSent() 获取<p>每小时发短信上限</p>
 * @method void setRateLimitSmsSent(integer $RateLimitSmsSent) 设置<p>每小时发短信上限</p>
 * @method integer getRateLimitTokenRefresh() 获取<p>5分钟token refresh上限</p>
 * @method void setRateLimitTokenRefresh(integer $RateLimitTokenRefresh) 设置<p>5分钟token refresh上限</p>
 * @method integer getRateLimitVerify() 获取<p>5分钟verify上限</p>
 * @method void setRateLimitVerify(integer $RateLimitVerify) 设置<p>5分钟verify上限</p>
 * @method boolean getSamlAllowEncryptedAssertions() 获取<p>允许加密断言</p>
 * @method void setSamlAllowEncryptedAssertions(boolean $SamlAllowEncryptedAssertions) 设置<p>允许加密断言</p>
 * @method boolean getSamlEnabled() 获取<p>启用SAML</p>
 * @method void setSamlEnabled(boolean $SamlEnabled) 设置<p>启用SAML</p>
 * @method string getSamlExternalUrl() 获取<p>SAML对外URL</p>
 * @method void setSamlExternalUrl(string $SamlExternalUrl) 设置<p>SAML对外URL</p>
 * @method boolean getSecurityCaptchaEnabled() 获取<p>启用CAPTCHA</p>
 * @method void setSecurityCaptchaEnabled(boolean $SecurityCaptchaEnabled) 设置<p>启用CAPTCHA</p>
 * @method string getSecurityCaptchaProvider() 获取<p>CAPTCHA提供商(hcaptcha/turnstile)</p>
 * @method void setSecurityCaptchaProvider(string $SecurityCaptchaProvider) 设置<p>CAPTCHA提供商(hcaptcha/turnstile)</p>
 * @method string getSecurityCaptchaSecret() 获取<p>CAPTCHA密钥(敏感)</p>
 * @method void setSecurityCaptchaSecret(string $SecurityCaptchaSecret) 设置<p>CAPTCHA密钥(敏感)</p>
 * @method boolean getSecurityManualLinkingEnabled() 获取<p>允许手动绑定identity</p>
 * @method void setSecurityManualLinkingEnabled(boolean $SecurityManualLinkingEnabled) 设置<p>允许手动绑定identity</p>
 * @method integer getSecurityRefreshTokenReuseInterval() 获取<p>refresh token复用窗口(秒)</p>
 * @method void setSecurityRefreshTokenReuseInterval(integer $SecurityRefreshTokenReuseInterval) 设置<p>refresh token复用窗口(秒)</p>
 * @method boolean getSecurityUpdatePwdReAuth() 获取<p>SecurityUpdatePwdReAuth</p>
 * @method void setSecurityUpdatePwdReAuth(boolean $SecurityUpdatePwdReAuth) 设置<p>SecurityUpdatePwdReAuth</p>
 * @method string getSiteUrl() 获取<p>主站URL</p>
 * @method void setSiteUrl(string $SiteUrl) 设置<p>主站URL</p>
 * @method boolean getSmsAUTOCONFIRM() 获取<p>是否免短信验证直接确认手机号</p>
 * @method void setSmsAUTOCONFIRM(boolean $SmsAUTOCONFIRM) 设置<p>是否免短信验证直接确认手机号</p>
 * @method integer getSmsMaxFrequency() 获取<p>同一手机号最短发信间隔(秒)</p>
 * @method void setSmsMaxFrequency(integer $SmsMaxFrequency) 设置<p>同一手机号最短发信间隔(秒)</p>
 * @method integer getSmsOtpExp() 获取<p>短信OTP过期时间(秒)</p>
 * @method void setSmsOtpExp(integer $SmsOtpExp) 设置<p>短信OTP过期时间(秒)</p>
 * @method integer getSmsOtpLength() 获取<p>短信OTP长度</p>
 * @method void setSmsOtpLength(integer $SmsOtpLength) 设置<p>短信OTP长度</p>
 * @method string getSmsProvider() 获取<p>短信服务商(twilio/messagebird/textlocal/vonage等)</p>
 * @method void setSmsProvider(string $SmsProvider) 设置<p>短信服务商(twilio/messagebird/textlocal/vonage等)</p>
 * @method string getSmsTestOtp() 获取<p>测试用固定OTP(手机号:验证码,多个逗号分隔)</p>
 * @method void setSmsTestOtp(string $SmsTestOtp) 设置<p>测试用固定OTP(手机号:验证码,多个逗号分隔)</p>
 * @method string getSmtpAdminEmail() 获取<p>SMTP管理员邮箱</p>
 * @method void setSmtpAdminEmail(string $SmtpAdminEmail) 设置<p>SMTP管理员邮箱</p>
 * @method string getSmtpHeaders() 获取<p>自定义SMTP头(JSON)</p>
 * @method void setSmtpHeaders(string $SmtpHeaders) 设置<p>自定义SMTP头(JSON)</p>
 * @method string getSmtpHost() 获取<p>SMTP主机</p>
 * @method void setSmtpHost(string $SmtpHost) 设置<p>SMTP主机</p>
 * @method boolean getSmtpLoggingEnabled() 获取<p>SMTP日志</p>
 * @method void setSmtpLoggingEnabled(boolean $SmtpLoggingEnabled) 设置<p>SMTP日志</p>
 * @method integer getSmtpMaxFrequency() 获取<p>最短发信间隔(秒)</p>
 * @method void setSmtpMaxFrequency(integer $SmtpMaxFrequency) 设置<p>最短发信间隔(秒)</p>
 * @method string getSmtpPass() 获取<p>SMTP密码(敏感)</p>
 * @method void setSmtpPass(string $SmtpPass) 设置<p>SMTP密码(敏感)</p>
 * @method integer getSmtpPort() 获取<p>SMTP端口</p>
 * @method void setSmtpPort(integer $SmtpPort) 设置<p>SMTP端口</p>
 * @method string getSmtpSenderName() 获取<p>发件人名称</p>
 * @method void setSmtpSenderName(string $SmtpSenderName) 设置<p>发件人名称</p>
 * @method string getSmtpUser() 获取<p>SMTP用户</p>
 * @method void setSmtpUser(string $SmtpUser) 设置<p>SMTP用户</p>
 * @method string getUriAllowList() 获取<p>重定向白名单(CSV)</p>
 * @method void setUriAllowList(string $UriAllowList) 设置<p>重定向白名单(CSV)</p>
 * @method boolean getSecurityUpdatePwdCurrentPwd() 获取<p>更新时需要输入当前密码</p>
 * @method void setSecurityUpdatePwdCurrentPwd(boolean $SecurityUpdatePwdCurrentPwd) 设置<p>更新时需要输入当前密码</p>
 * @method boolean getExternalAppleEmailOptional() 获取<p>允许没有电子邮件地址的用户使用</p>
 * @method void setExternalAppleEmailOptional(boolean $ExternalAppleEmailOptional) 设置<p>允许没有电子邮件地址的用户使用</p>
 * @method string getSmsTestOtpValidUntil() 获取<p>测试OTP有效期截止时间</p>
 * @method void setSmsTestOtpValidUntil(string $SmsTestOtpValidUntil) 设置<p>测试OTP有效期截止时间</p>
 * @method string getSmsBYOAuthType() 获取<p>BYO短信授权方式(secret_key=自填密钥,默认;assume_role=CAM策略授权,仅腾讯云,发送时按envID取STS临时凭证,无需托管密钥)</p>
 * @method void setSmsBYOAuthType(string $SmsBYOAuthType) 设置<p>BYO短信授权方式(secret_key=自填密钥,默认;assume_role=CAM策略授权,仅腾讯云,发送时按envID取STS临时凭证,无需托管密钥)</p>
 * @method string getSmsBYOSecretId() 获取<p>BYO短信 SecretId(阿里云为AccessKey ID;auth_type=secret_key时必填,明文存储可回显)</p>
 * @method void setSmsBYOSecretId(string $SmsBYOSecretId) 设置<p>BYO短信 SecretId(阿里云为AccessKey ID;auth_type=secret_key时必填,明文存储可回显)</p>
 * @method string getSmsBYOSecretKey() 获取<p>BYO短信 SecretKey(阿里云为AccessKey Secret;敏感,加密落库,回读掩码)</p>
 * @method void setSmsBYOSecretKey(string $SmsBYOSecretKey) 设置<p>BYO短信 SecretKey(阿里云为AccessKey Secret;敏感,加密落库,回读掩码)</p>
 * @method string getSmsBYOCredentialKeyId() 获取<p>BYO短信凭据keyID(凭据管理服务托管密钥的引用,与自填密钥二选一)</p>
 * @method void setSmsBYOCredentialKeyId(string $SmsBYOCredentialKeyId) 设置<p>BYO短信凭据keyID(凭据管理服务托管密钥的引用,与自填密钥二选一)</p>
 * @method string getSmsBYOSdkAppId() 获取<p>腾讯云短信 SDK AppId(仅腾讯云;阿里云无需填写)</p>
 * @method void setSmsBYOSdkAppId(string $SmsBYOSdkAppId) 设置<p>腾讯云短信 SDK AppId(仅腾讯云;阿里云无需填写)</p>
 * @method string getSmsBYOSignName() 获取<p>短信签名(腾讯云/阿里云通用)</p>
 * @method void setSmsBYOSignName(string $SmsBYOSignName) 设置<p>短信签名(腾讯云/阿里云通用)</p>
 * @method string getSmsBYOTemplateId() 获取<p>短信模板ID(阿里云填模板CODE;模板变量固定为${code})</p>
 * @method void setSmsBYOTemplateId(string $SmsBYOTemplateId) 设置<p>短信模板ID(阿里云填模板CODE;模板变量固定为${code})</p>
 * @method string getSmsBYOSenderId() 获取<p>短信SenderId(可选,仅腾讯云国际/港澳台短信,国内必须为空)</p>
 * @method void setSmsBYOSenderId(string $SmsBYOSenderId) 设置<p>短信SenderId(可选,仅腾讯云国际/港澳台短信,国内必须为空)</p>
 * @method string getSmsBYOTemplateExtendParam() 获取<p>当短信自定义模板含多个占位符时，平台只负责生成验证码值，其余占位符由调用方在此提供。  无需提供验证码对应的占位的值，验证码由云开发平台侧生成。 如果是命名占位的服务商的短信模板，这里的参数按照需要对应的占位的key和value，会按照对应的key和value在发送短信时，填充到模板中。 如果是序号占位的服务商的短信模板，这里的参数不需要key, 只需要填写对应的value, 会按照填写的顺序依次填充到模板中。</p><p>参数格式：必须是json类型的字符串</p>
 * @method void setSmsBYOTemplateExtendParam(string $SmsBYOTemplateExtendParam) 设置<p>当短信自定义模板含多个占位符时，平台只负责生成验证码值，其余占位符由调用方在此提供。  无需提供验证码对应的占位的值，验证码由云开发平台侧生成。 如果是命名占位的服务商的短信模板，这里的参数按照需要对应的占位的key和value，会按照对应的key和value在发送短信时，填充到模板中。 如果是序号占位的服务商的短信模板，这里的参数不需要key, 只需要填写对应的value, 会按照填写的顺序依次填充到模板中。</p><p>参数格式：必须是json类型的字符串</p>
 * @method string getSmsBYOType() 获取<p>短信验证码发送通道类型。</p><p>枚举值：</p><ul><li>template： 自定义短信模板配置，需要配置对应的短信服务商使用<br>腾讯云 · 凭据管理服务托管（keyID(云开发平台-扩展功能-授权管理界面获取， 如果不填会默认创建一个key) + ak/sk）<br>&quot;Config&quot;: {<br>  &quot;SmsBYOType&quot;: &quot;template&quot;,<br>  &quot;SmsProvider&quot;: &quot;tencent&quot;,<br>  &quot;SmsBYOAuthType&quot;: &quot;secret_key&quot;,<br>  &quot;SmsBYOSdkAppId&quot;: &quot;1400000000&quot;,<br>  &quot;SmsBYOSignName&quot;: &quot;签名&quot;,<br>  &quot;SmsBYOTemplateId&quot;: &quot;123456&quot;,<br>  &quot;SmsBYOCredentialKeyId&quot;: &quot;smsLoginKey_tencent_cn&quot;,<br>  &quot;SmsBYOSecretId&quot;: &quot;AKID-xxx&quot;,<br>  &quot;SmsBYOSecretKey&quot;: &quot;sk-xxx&quot;<br>}<br>腾讯云 · CAM 策略授权（仅限同一个uin账号下）<br>&quot;Config&quot;: {<br>  &quot;SmsBYOType&quot;: &quot;template&quot;,<br>  &quot;SmsProvider&quot;: &quot;tencent&quot;,<br>  &quot;SmsBYOAuthType&quot;: &quot;assume_role&quot;,<br>  &quot;SmsBYOSdkAppId&quot;: &quot;1400000000&quot;,<br>  &quot;SmsBYOSignName&quot;: &quot;签名&quot;,<br>  &quot;SmsBYOTemplateId&quot;: &quot;123456&quot;<br>}</li><li>function： 使用云函数作为短信发送通道，需配合 CloudFunction 参数使用</li></ul>
 * @method void setSmsBYOType(string $SmsBYOType) 设置<p>短信验证码发送通道类型。</p><p>枚举值：</p><ul><li>template： 自定义短信模板配置，需要配置对应的短信服务商使用<br>腾讯云 · 凭据管理服务托管（keyID(云开发平台-扩展功能-授权管理界面获取， 如果不填会默认创建一个key) + ak/sk）<br>&quot;Config&quot;: {<br>  &quot;SmsBYOType&quot;: &quot;template&quot;,<br>  &quot;SmsProvider&quot;: &quot;tencent&quot;,<br>  &quot;SmsBYOAuthType&quot;: &quot;secret_key&quot;,<br>  &quot;SmsBYOSdkAppId&quot;: &quot;1400000000&quot;,<br>  &quot;SmsBYOSignName&quot;: &quot;签名&quot;,<br>  &quot;SmsBYOTemplateId&quot;: &quot;123456&quot;,<br>  &quot;SmsBYOCredentialKeyId&quot;: &quot;smsLoginKey_tencent_cn&quot;,<br>  &quot;SmsBYOSecretId&quot;: &quot;AKID-xxx&quot;,<br>  &quot;SmsBYOSecretKey&quot;: &quot;sk-xxx&quot;<br>}<br>腾讯云 · CAM 策略授权（仅限同一个uin账号下）<br>&quot;Config&quot;: {<br>  &quot;SmsBYOType&quot;: &quot;template&quot;,<br>  &quot;SmsProvider&quot;: &quot;tencent&quot;,<br>  &quot;SmsBYOAuthType&quot;: &quot;assume_role&quot;,<br>  &quot;SmsBYOSdkAppId&quot;: &quot;1400000000&quot;,<br>  &quot;SmsBYOSignName&quot;: &quot;签名&quot;,<br>  &quot;SmsBYOTemplateId&quot;: &quot;123456&quot;<br>}</li><li>function： 使用云函数作为短信发送通道，需配合 CloudFunction 参数使用</li></ul>
 * @method string getSmsBYOFunctionName() 获取<p>发送验证码的云函数名，当前仅支持 SendVerificationCode。</p><p>函数入参：</p><ul><li>Mobile：字符串（手机号，连续 E.164 格式，如 +8613800000000）</li><li>VerificationCode：字符串（验证码，如 123456）</li></ul><p>函数返回值：</p><ul><li>ErrorCode：int（0 表示成功，非 0 表示失败）</li><li>ErrorMessage：字符串（ErrorCode 非 0 时返回错误信息）</li></ul>
 * @method void setSmsBYOFunctionName(string $SmsBYOFunctionName) 设置<p>发送验证码的云函数名，当前仅支持 SendVerificationCode。</p><p>函数入参：</p><ul><li>Mobile：字符串（手机号，连续 E.164 格式，如 +8613800000000）</li><li>VerificationCode：字符串（验证码，如 123456）</li></ul><p>函数返回值：</p><ul><li>ErrorCode：int（0 表示成功，非 0 表示失败）</li><li>ErrorMessage：字符串（ErrorCode 非 0 时返回错误信息）</li></ul>
 * @method boolean getExternalGoogleEnabled() 获取<p>Google 登录总开关。默认 false。关闭后 /authorize?provider=google 与 signInWithIdToken（google issuer）均不可用</p>
 * @method void setExternalGoogleEnabled(boolean $ExternalGoogleEnabled) 设置<p>Google 登录总开关。默认 false。关闭后 /authorize?provider=google 与 signInWithIdToken（google issuer）均不可用</p>
 * @method string getExternalGoogleClientId() 获取<p>Google Cloud Console 创建的 OAuth Client ID（通常是 xxx.apps.googleusercontent.com）。</p>
 * @method void setExternalGoogleClientId(string $ExternalGoogleClientId) 设置<p>Google Cloud Console 创建的 OAuth Client ID（通常是 xxx.apps.googleusercontent.com）。</p>
 * @method string getExternalGoogleSecret() 获取<p>Google Client Id对应的Client Secret（GOCSPX- 前缀）。</p>
 * @method void setExternalGoogleSecret(string $ExternalGoogleSecret) 设置<p>Google Client Id对应的Client Secret（GOCSPX- 前缀）。</p>
 * @method string getExternalGoogleAdditionalClientIds() 获取<p>Google附加的Client ID。<br>在主 Client ID 之外，追加该 provider 可接受的其他 Client ID，用于 id_token 的 aud 校验白名单。仅 grant_type=id_token 登录（原生 SDK 登录）；授权码流程只用主 Client ID。<br>使用场景：<br>Web / iOS / Android 在 Google Cloud Console 是三个独立 OAuth Client，client_id 各不相同。原生端用 Google SDK 登录拿到的 id_token，其 aud 是平台自己的 client_id，不是 Web 端的。不配则报 Unacceptable audience in id_token。</p>
 * @method void setExternalGoogleAdditionalClientIds(string $ExternalGoogleAdditionalClientIds) 设置<p>Google附加的Client ID。<br>在主 Client ID 之外，追加该 provider 可接受的其他 Client ID，用于 id_token 的 aud 校验白名单。仅 grant_type=id_token 登录（原生 SDK 登录）；授权码流程只用主 Client ID。<br>使用场景：<br>Web / iOS / Android 在 Google Cloud Console 是三个独立 OAuth Client，client_id 各不相同。原生端用 Google SDK 登录拿到的 id_token，其 aud 是平台自己的 client_id，不是 Web 端的。不配则报 Unacceptable audience in id_token。</p>
 * @method boolean getExternalGoogleSkipNonceCheck() 获取<p>Google跳过 OIDC id_token 的 nonce 校验。默认 false。仅当第三方端自身不回传 nonce 时才开，开启会削弱重放防护，生产不建议</p>
 * @method void setExternalGoogleSkipNonceCheck(boolean $ExternalGoogleSkipNonceCheck) 设置<p>Google跳过 OIDC id_token 的 nonce 校验。默认 false。仅当第三方端自身不回传 nonce 时才开，开启会削弱重放防护，生产不建议</p>
 */
class AuthConfig extends AbstractModel
{
    /**
     * @var boolean <p>启用自定义OAuth Provider</p>
     */
    public $CustomOauthEnabled;

    /**
     * @var boolean <p>关闭注册</p>
     */
    public $DisableSignup;

    /**
     * @var boolean <p>允许匿名用户</p>
     */
    public $ExternalAnonymousUsersEnabled;

    /**
     * @var string <p>Apple 附加client id。<br>在主 Client ID 之外，追加该 provider 可接受的其他 Client ID，用于 id_token 的 aud 校验白名单。仅 grant_type=id_token 登录（原生 SDK 登录）；授权码流程只用主 Client ID。<br>使用场景：<br>Apple 的 Web 登录用 Services ID，iOS/macOS 原生「Sign in with Apple」用 App Bundle ID，两者 ID 不同，都需被接受。</p>
     */
    public $ExternalAppleAdditionalClientIds;

    /**
     * @var string <p>apple OAuth client id</p>
     */
    public $ExternalAppleClientId;

    /**
     * @var boolean <p>apple 启用开关</p>
     */
    public $ExternalAppleEnabled;

    /**
     * @var string <p>apple OAuth client secret(敏感)</p>
     */
    public $ExternalAppleSecret;

    /**
     * @var boolean <p>启用邮箱登录</p>
     */
    public $ExternalEmailEnabled;

    /**
     * @var boolean <p>启用邮箱MagicLink</p>
     */
    public $ExternalEmailMagicLinkEnabled;

    /**
     * @var string <p>github OAuth client id</p>
     */
    public $ExternalGithubClientId;

    /**
     * @var boolean <p>github 启用开关</p>
     */
    public $ExternalGithubEnabled;

    /**
     * @var string <p>github OAuth client secret(敏感)</p>
     */
    public $ExternalGithubSecret;

    /**
     * @var boolean <p>启用手机号登录</p>
     */
    public $ExternalPhoneEnabled;

    /**
     * @var string <p>OAuth默认回调URL</p>
     */
    public $ExternalRedirectUrl;

    /**
     * @var integer <p>JWT过期时间(秒)</p>
     */
    public $JwtExp;

    /**
     * @var boolean <p>允许未验证邮箱登录</p>
     */
    public $MailerAllowUnverifiedEmailSignIns;

    /**
     * @var boolean <p>免邮箱验证</p>
     */
    public $MailerAUTOCONFIRM;

    /**
     * @var integer <p>邮件OTP过期(秒)</p>
     */
    public $MailerOtpExp;

    /**
     * @var integer <p>邮件OTP长度</p>
     */
    public $MailerOtpLength;

    /**
     * @var boolean <p>安全邮箱变更</p>
     */
    public $MailerSecureEmailChangeEnabled;

    /**
     * @var string <p>确认邮件主题</p>
     */
    public $MailerSubjectsConfirmation;

    /**
     * @var string <p>邮箱变更邮件主题</p>
     */
    public $MailerSubjectsEmailChange;

    /**
     * @var string <p>邀请邮件主题</p>
     */
    public $MailerSubjectsInvite;

    /**
     * @var string <p>魔法链接邮件主题</p>
     */
    public $MailerSubjectsMagicLink;

    /**
     * @var string <p>重认证邮件主题</p>
     */
    public $MailerSubjectsREAUTHENTICATION;

    /**
     * @var string <p>密码恢复邮件主题</p>
     */
    public $MailerSubjectsRecovery;

    /**
     * @var string <p>密码已变更通知邮件主题</p>
     */
    public $MailerSubjectsPasswordChangedNotification;

    /**
     * @var string <p>邮箱已变更通知邮件主题</p>
     */
    public $MailerSubjectsEmailChangedNotification;

    /**
     * @var string <p>手机号已变更通知邮件主题</p>
     */
    public $MailerSubjectsPhoneChangedNotification;

    /**
     * @var string <p>身份已绑定通知邮件主题</p>
     */
    public $MailerSubjectsIdentityLinkedNotification;

    /**
     * @var string <p>身份已解绑通知邮件主题</p>
     */
    public $MailerSubjectsIdentityUnLinkedNotification;

    /**
     * @var string <p>MFA因子已绑定通知邮件主题</p>
     */
    public $MailerSubjectsMfaFactorEnrolledNotification;

    /**
     * @var string <p>MFA因子已解绑通知邮件主题</p>
     */
    public $MailerSubjectsMfaFactorUnEnrolledNotification;

    /**
     * @var string <p>确认邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_CONFIRMATION_CONTENT;非空时直接作邮件正文)</p>
     */
    public $MailerTemplatesConfirmationContent;

    /**
     * @var string <p>邮箱变更邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_EMAIL_CHANGE_CONTENT;非空时直接作邮件正文)</p>
     */
    public $MailerTemplatesEmailChangeContent;

    /**
     * @var string <p>邀请邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_INVITE_CONTENT;非空时直接作邮件正文)</p>
     */
    public $MailerTemplatesInviteContent;

    /**
     * @var string <p>魔法链接邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_MAGIC_LINK_CONTENT;非空时直接作邮件正文)</p>
     */
    public $MailerTemplatesMagicLinkContent;

    /**
     * @var string <p>重认证邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_REAUTHENTICATION_CONTENT;非空时直接作邮件正文)</p>
     */
    public $MailerTemplatesREAUTHENTICATIONContent;

    /**
     * @var string <p>密码恢复邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_RECOVERY_CONTENT;非空时直接作邮件正文)</p>
     */
    public $MailerTemplatesRecoveryContent;

    /**
     * @var string <p>密码已变更通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_PASSWORD_CHANGED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
     */
    public $MailerTemplatesPasswordChangedNotificationContent;

    /**
     * @var string <p>邮箱已变更通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_EMAIL_CHANGED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
     */
    public $MailerTemplatesEmailChangedNotificationContent;

    /**
     * @var string <p>手机号已变更通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_PHONE_CHANGED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
     */
    public $MailerTemplatesPhoneChangedNotificationContent;

    /**
     * @var string <p>身份已绑定通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_IDENTITY_LINKED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
     */
    public $MailerTemplatesIdentityLinkedNotificationContent;

    /**
     * @var string <p>身份已解绑通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_IDENTITY_UNLINKED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
     */
    public $MailerTemplatesIdentityUnLinkedNotificationContent;

    /**
     * @var string <p>MFA因子已绑定通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_MFA_FACTOR_ENROLLED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
     */
    public $MailerTemplatesMfaFactorEnrolledNotificationContent;

    /**
     * @var string <p>MFA因子已解绑通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_MFA_FACTOR_UNENROLLED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
     */
    public $MailerTemplatesMfaFactorUnEnrolledNotificationContent;

    /**
     * @var boolean <p>启用密码已变更通知邮件(对齐Supabase MAILER_NOTIFICATIONS_PASSWORD_CHANGED_ENABLED)</p>
     */
    public $MailerNotificationsPasswordChangedEnabled;

    /**
     * @var boolean <p>启用邮箱已变更通知邮件(对齐Supabase MAILER_NOTIFICATIONS_EMAIL_CHANGED_ENABLED)</p>
     */
    public $MailerNotificationsEmailChangedEnabled;

    /**
     * @var boolean <p>启用手机号已变更通知邮件(对齐Supabase MAILER_NOTIFICATIONS_PHONE_CHANGED_ENABLED)</p>
     */
    public $MailerNotificationsPhoneChangedEnabled;

    /**
     * @var boolean <p>启用身份已绑定通知邮件(对齐Supabase MAILER_NOTIFICATIONS_IDENTITY_LINKED_ENABLED)</p>
     */
    public $MailerNotificationsIdentityLinkedEnabled;

    /**
     * @var boolean <p>启用身份已解绑通知邮件(对齐Supabase MAILER_NOTIFICATIONS_IDENTITY_UNLINKED_ENABLED)</p>
     */
    public $MailerNotificationsIdentityUnLinkedEnabled;

    /**
     * @var boolean <p>启用MFA因子已绑定通知邮件(对齐Supabase MAILER_NOTIFICATIONS_MFA_FACTOR_ENROLLED_ENABLED)</p>
     */
    public $MailerNotificationsMfaFactorEnrolledEnabled;

    /**
     * @var boolean <p>启用MFA因子已解绑通知邮件(对齐Supabase MAILER_NOTIFICATIONS_MFA_FACTOR_UNENROLLED_ENABLED)</p>
     */
    public $MailerNotificationsMfaFactorUnEnrolledEnabled;

    /**
     * @var string <p>确认邮件回跳URL相对路径</p>
     */
    public $MailerUrlPathsConfirmation;

    /**
     * @var string <p>邮箱变更邮件回跳URL相对路径</p>
     */
    public $MailerUrlPathsEmailChange;

    /**
     * @var string <p>邀请邮件回跳URL相对路径</p>
     */
    public $MailerUrlPathsInvite;

    /**
     * @var string <p>密码恢复邮件回跳URL相对路径</p>
     */
    public $MailerUrlPathsRecovery;

    /**
     * @var integer <p>密码最短长度</p>
     */
    public $PasswordMinLength;

    /**
     * @var string <p>密码必需字符类别</p>
     */
    public $PasswordRequiredCharacters;

    /**
     * @var integer <p>匿名用户请求上限</p>
     */
    public $RateLimitAnonymousUsers;

    /**
     * @var integer <p>每小时发信上限</p>
     */
    public $RateLimitEmailSent;

    /**
     * @var integer <p>每小时OTP上限</p>
     */
    public $RateLimitOtp;

    /**
     * @var integer <p>每小时发短信上限</p>
     */
    public $RateLimitSmsSent;

    /**
     * @var integer <p>5分钟token refresh上限</p>
     */
    public $RateLimitTokenRefresh;

    /**
     * @var integer <p>5分钟verify上限</p>
     */
    public $RateLimitVerify;

    /**
     * @var boolean <p>允许加密断言</p>
     */
    public $SamlAllowEncryptedAssertions;

    /**
     * @var boolean <p>启用SAML</p>
     */
    public $SamlEnabled;

    /**
     * @var string <p>SAML对外URL</p>
     */
    public $SamlExternalUrl;

    /**
     * @var boolean <p>启用CAPTCHA</p>
     */
    public $SecurityCaptchaEnabled;

    /**
     * @var string <p>CAPTCHA提供商(hcaptcha/turnstile)</p>
     */
    public $SecurityCaptchaProvider;

    /**
     * @var string <p>CAPTCHA密钥(敏感)</p>
     */
    public $SecurityCaptchaSecret;

    /**
     * @var boolean <p>允许手动绑定identity</p>
     */
    public $SecurityManualLinkingEnabled;

    /**
     * @var integer <p>refresh token复用窗口(秒)</p>
     */
    public $SecurityRefreshTokenReuseInterval;

    /**
     * @var boolean <p>SecurityUpdatePwdReAuth</p>
     */
    public $SecurityUpdatePwdReAuth;

    /**
     * @var string <p>主站URL</p>
     */
    public $SiteUrl;

    /**
     * @var boolean <p>是否免短信验证直接确认手机号</p>
     */
    public $SmsAUTOCONFIRM;

    /**
     * @var integer <p>同一手机号最短发信间隔(秒)</p>
     */
    public $SmsMaxFrequency;

    /**
     * @var integer <p>短信OTP过期时间(秒)</p>
     */
    public $SmsOtpExp;

    /**
     * @var integer <p>短信OTP长度</p>
     */
    public $SmsOtpLength;

    /**
     * @var string <p>短信服务商(twilio/messagebird/textlocal/vonage等)</p>
     */
    public $SmsProvider;

    /**
     * @var string <p>测试用固定OTP(手机号:验证码,多个逗号分隔)</p>
     */
    public $SmsTestOtp;

    /**
     * @var string <p>SMTP管理员邮箱</p>
     */
    public $SmtpAdminEmail;

    /**
     * @var string <p>自定义SMTP头(JSON)</p>
     */
    public $SmtpHeaders;

    /**
     * @var string <p>SMTP主机</p>
     */
    public $SmtpHost;

    /**
     * @var boolean <p>SMTP日志</p>
     */
    public $SmtpLoggingEnabled;

    /**
     * @var integer <p>最短发信间隔(秒)</p>
     */
    public $SmtpMaxFrequency;

    /**
     * @var string <p>SMTP密码(敏感)</p>
     */
    public $SmtpPass;

    /**
     * @var integer <p>SMTP端口</p>
     */
    public $SmtpPort;

    /**
     * @var string <p>发件人名称</p>
     */
    public $SmtpSenderName;

    /**
     * @var string <p>SMTP用户</p>
     */
    public $SmtpUser;

    /**
     * @var string <p>重定向白名单(CSV)</p>
     */
    public $UriAllowList;

    /**
     * @var boolean <p>更新时需要输入当前密码</p>
     */
    public $SecurityUpdatePwdCurrentPwd;

    /**
     * @var boolean <p>允许没有电子邮件地址的用户使用</p>
     */
    public $ExternalAppleEmailOptional;

    /**
     * @var string <p>测试OTP有效期截止时间</p>
     */
    public $SmsTestOtpValidUntil;

    /**
     * @var string <p>BYO短信授权方式(secret_key=自填密钥,默认;assume_role=CAM策略授权,仅腾讯云,发送时按envID取STS临时凭证,无需托管密钥)</p>
     */
    public $SmsBYOAuthType;

    /**
     * @var string <p>BYO短信 SecretId(阿里云为AccessKey ID;auth_type=secret_key时必填,明文存储可回显)</p>
     */
    public $SmsBYOSecretId;

    /**
     * @var string <p>BYO短信 SecretKey(阿里云为AccessKey Secret;敏感,加密落库,回读掩码)</p>
     */
    public $SmsBYOSecretKey;

    /**
     * @var string <p>BYO短信凭据keyID(凭据管理服务托管密钥的引用,与自填密钥二选一)</p>
     */
    public $SmsBYOCredentialKeyId;

    /**
     * @var string <p>腾讯云短信 SDK AppId(仅腾讯云;阿里云无需填写)</p>
     */
    public $SmsBYOSdkAppId;

    /**
     * @var string <p>短信签名(腾讯云/阿里云通用)</p>
     */
    public $SmsBYOSignName;

    /**
     * @var string <p>短信模板ID(阿里云填模板CODE;模板变量固定为${code})</p>
     */
    public $SmsBYOTemplateId;

    /**
     * @var string <p>短信SenderId(可选,仅腾讯云国际/港澳台短信,国内必须为空)</p>
     */
    public $SmsBYOSenderId;

    /**
     * @var string <p>当短信自定义模板含多个占位符时，平台只负责生成验证码值，其余占位符由调用方在此提供。  无需提供验证码对应的占位的值，验证码由云开发平台侧生成。 如果是命名占位的服务商的短信模板，这里的参数按照需要对应的占位的key和value，会按照对应的key和value在发送短信时，填充到模板中。 如果是序号占位的服务商的短信模板，这里的参数不需要key, 只需要填写对应的value, 会按照填写的顺序依次填充到模板中。</p><p>参数格式：必须是json类型的字符串</p>
     */
    public $SmsBYOTemplateExtendParam;

    /**
     * @var string <p>短信验证码发送通道类型。</p><p>枚举值：</p><ul><li>template： 自定义短信模板配置，需要配置对应的短信服务商使用<br>腾讯云 · 凭据管理服务托管（keyID(云开发平台-扩展功能-授权管理界面获取， 如果不填会默认创建一个key) + ak/sk）<br>&quot;Config&quot;: {<br>  &quot;SmsBYOType&quot;: &quot;template&quot;,<br>  &quot;SmsProvider&quot;: &quot;tencent&quot;,<br>  &quot;SmsBYOAuthType&quot;: &quot;secret_key&quot;,<br>  &quot;SmsBYOSdkAppId&quot;: &quot;1400000000&quot;,<br>  &quot;SmsBYOSignName&quot;: &quot;签名&quot;,<br>  &quot;SmsBYOTemplateId&quot;: &quot;123456&quot;,<br>  &quot;SmsBYOCredentialKeyId&quot;: &quot;smsLoginKey_tencent_cn&quot;,<br>  &quot;SmsBYOSecretId&quot;: &quot;AKID-xxx&quot;,<br>  &quot;SmsBYOSecretKey&quot;: &quot;sk-xxx&quot;<br>}<br>腾讯云 · CAM 策略授权（仅限同一个uin账号下）<br>&quot;Config&quot;: {<br>  &quot;SmsBYOType&quot;: &quot;template&quot;,<br>  &quot;SmsProvider&quot;: &quot;tencent&quot;,<br>  &quot;SmsBYOAuthType&quot;: &quot;assume_role&quot;,<br>  &quot;SmsBYOSdkAppId&quot;: &quot;1400000000&quot;,<br>  &quot;SmsBYOSignName&quot;: &quot;签名&quot;,<br>  &quot;SmsBYOTemplateId&quot;: &quot;123456&quot;<br>}</li><li>function： 使用云函数作为短信发送通道，需配合 CloudFunction 参数使用</li></ul>
     */
    public $SmsBYOType;

    /**
     * @var string <p>发送验证码的云函数名，当前仅支持 SendVerificationCode。</p><p>函数入参：</p><ul><li>Mobile：字符串（手机号，连续 E.164 格式，如 +8613800000000）</li><li>VerificationCode：字符串（验证码，如 123456）</li></ul><p>函数返回值：</p><ul><li>ErrorCode：int（0 表示成功，非 0 表示失败）</li><li>ErrorMessage：字符串（ErrorCode 非 0 时返回错误信息）</li></ul>
     */
    public $SmsBYOFunctionName;

    /**
     * @var boolean <p>Google 登录总开关。默认 false。关闭后 /authorize?provider=google 与 signInWithIdToken（google issuer）均不可用</p>
     */
    public $ExternalGoogleEnabled;

    /**
     * @var string <p>Google Cloud Console 创建的 OAuth Client ID（通常是 xxx.apps.googleusercontent.com）。</p>
     */
    public $ExternalGoogleClientId;

    /**
     * @var string <p>Google Client Id对应的Client Secret（GOCSPX- 前缀）。</p>
     */
    public $ExternalGoogleSecret;

    /**
     * @var string <p>Google附加的Client ID。<br>在主 Client ID 之外，追加该 provider 可接受的其他 Client ID，用于 id_token 的 aud 校验白名单。仅 grant_type=id_token 登录（原生 SDK 登录）；授权码流程只用主 Client ID。<br>使用场景：<br>Web / iOS / Android 在 Google Cloud Console 是三个独立 OAuth Client，client_id 各不相同。原生端用 Google SDK 登录拿到的 id_token，其 aud 是平台自己的 client_id，不是 Web 端的。不配则报 Unacceptable audience in id_token。</p>
     */
    public $ExternalGoogleAdditionalClientIds;

    /**
     * @var boolean <p>Google跳过 OIDC id_token 的 nonce 校验。默认 false。仅当第三方端自身不回传 nonce 时才开，开启会削弱重放防护，生产不建议</p>
     */
    public $ExternalGoogleSkipNonceCheck;

    /**
     * @param boolean $CustomOauthEnabled <p>启用自定义OAuth Provider</p>
     * @param boolean $DisableSignup <p>关闭注册</p>
     * @param boolean $ExternalAnonymousUsersEnabled <p>允许匿名用户</p>
     * @param string $ExternalAppleAdditionalClientIds <p>Apple 附加client id。<br>在主 Client ID 之外，追加该 provider 可接受的其他 Client ID，用于 id_token 的 aud 校验白名单。仅 grant_type=id_token 登录（原生 SDK 登录）；授权码流程只用主 Client ID。<br>使用场景：<br>Apple 的 Web 登录用 Services ID，iOS/macOS 原生「Sign in with Apple」用 App Bundle ID，两者 ID 不同，都需被接受。</p>
     * @param string $ExternalAppleClientId <p>apple OAuth client id</p>
     * @param boolean $ExternalAppleEnabled <p>apple 启用开关</p>
     * @param string $ExternalAppleSecret <p>apple OAuth client secret(敏感)</p>
     * @param boolean $ExternalEmailEnabled <p>启用邮箱登录</p>
     * @param boolean $ExternalEmailMagicLinkEnabled <p>启用邮箱MagicLink</p>
     * @param string $ExternalGithubClientId <p>github OAuth client id</p>
     * @param boolean $ExternalGithubEnabled <p>github 启用开关</p>
     * @param string $ExternalGithubSecret <p>github OAuth client secret(敏感)</p>
     * @param boolean $ExternalPhoneEnabled <p>启用手机号登录</p>
     * @param string $ExternalRedirectUrl <p>OAuth默认回调URL</p>
     * @param integer $JwtExp <p>JWT过期时间(秒)</p>
     * @param boolean $MailerAllowUnverifiedEmailSignIns <p>允许未验证邮箱登录</p>
     * @param boolean $MailerAUTOCONFIRM <p>免邮箱验证</p>
     * @param integer $MailerOtpExp <p>邮件OTP过期(秒)</p>
     * @param integer $MailerOtpLength <p>邮件OTP长度</p>
     * @param boolean $MailerSecureEmailChangeEnabled <p>安全邮箱变更</p>
     * @param string $MailerSubjectsConfirmation <p>确认邮件主题</p>
     * @param string $MailerSubjectsEmailChange <p>邮箱变更邮件主题</p>
     * @param string $MailerSubjectsInvite <p>邀请邮件主题</p>
     * @param string $MailerSubjectsMagicLink <p>魔法链接邮件主题</p>
     * @param string $MailerSubjectsREAUTHENTICATION <p>重认证邮件主题</p>
     * @param string $MailerSubjectsRecovery <p>密码恢复邮件主题</p>
     * @param string $MailerSubjectsPasswordChangedNotification <p>密码已变更通知邮件主题</p>
     * @param string $MailerSubjectsEmailChangedNotification <p>邮箱已变更通知邮件主题</p>
     * @param string $MailerSubjectsPhoneChangedNotification <p>手机号已变更通知邮件主题</p>
     * @param string $MailerSubjectsIdentityLinkedNotification <p>身份已绑定通知邮件主题</p>
     * @param string $MailerSubjectsIdentityUnLinkedNotification <p>身份已解绑通知邮件主题</p>
     * @param string $MailerSubjectsMfaFactorEnrolledNotification <p>MFA因子已绑定通知邮件主题</p>
     * @param string $MailerSubjectsMfaFactorUnEnrolledNotification <p>MFA因子已解绑通知邮件主题</p>
     * @param string $MailerTemplatesConfirmationContent <p>确认邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_CONFIRMATION_CONTENT;非空时直接作邮件正文)</p>
     * @param string $MailerTemplatesEmailChangeContent <p>邮箱变更邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_EMAIL_CHANGE_CONTENT;非空时直接作邮件正文)</p>
     * @param string $MailerTemplatesInviteContent <p>邀请邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_INVITE_CONTENT;非空时直接作邮件正文)</p>
     * @param string $MailerTemplatesMagicLinkContent <p>魔法链接邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_MAGIC_LINK_CONTENT;非空时直接作邮件正文)</p>
     * @param string $MailerTemplatesREAUTHENTICATIONContent <p>重认证邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_REAUTHENTICATION_CONTENT;非空时直接作邮件正文)</p>
     * @param string $MailerTemplatesRecoveryContent <p>密码恢复邮件模板正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_RECOVERY_CONTENT;非空时直接作邮件正文)</p>
     * @param string $MailerTemplatesPasswordChangedNotificationContent <p>密码已变更通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_PASSWORD_CHANGED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
     * @param string $MailerTemplatesEmailChangedNotificationContent <p>邮箱已变更通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_EMAIL_CHANGED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
     * @param string $MailerTemplatesPhoneChangedNotificationContent <p>手机号已变更通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_PHONE_CHANGED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
     * @param string $MailerTemplatesIdentityLinkedNotificationContent <p>身份已绑定通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_IDENTITY_LINKED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
     * @param string $MailerTemplatesIdentityUnLinkedNotificationContent <p>身份已解绑通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_IDENTITY_UNLINKED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
     * @param string $MailerTemplatesMfaFactorEnrolledNotificationContent <p>MFA因子已绑定通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_MFA_FACTOR_ENROLLED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
     * @param string $MailerTemplatesMfaFactorUnEnrolledNotificationContent <p>MFA因子已解绑通知邮件正文(内联HTML,对齐Supabase Management API的MAILER_TEMPLATES_MFA_FACTOR_UNENROLLED_NOTIFICATION_CONTENT;非空时直接作邮件正文)</p>
     * @param boolean $MailerNotificationsPasswordChangedEnabled <p>启用密码已变更通知邮件(对齐Supabase MAILER_NOTIFICATIONS_PASSWORD_CHANGED_ENABLED)</p>
     * @param boolean $MailerNotificationsEmailChangedEnabled <p>启用邮箱已变更通知邮件(对齐Supabase MAILER_NOTIFICATIONS_EMAIL_CHANGED_ENABLED)</p>
     * @param boolean $MailerNotificationsPhoneChangedEnabled <p>启用手机号已变更通知邮件(对齐Supabase MAILER_NOTIFICATIONS_PHONE_CHANGED_ENABLED)</p>
     * @param boolean $MailerNotificationsIdentityLinkedEnabled <p>启用身份已绑定通知邮件(对齐Supabase MAILER_NOTIFICATIONS_IDENTITY_LINKED_ENABLED)</p>
     * @param boolean $MailerNotificationsIdentityUnLinkedEnabled <p>启用身份已解绑通知邮件(对齐Supabase MAILER_NOTIFICATIONS_IDENTITY_UNLINKED_ENABLED)</p>
     * @param boolean $MailerNotificationsMfaFactorEnrolledEnabled <p>启用MFA因子已绑定通知邮件(对齐Supabase MAILER_NOTIFICATIONS_MFA_FACTOR_ENROLLED_ENABLED)</p>
     * @param boolean $MailerNotificationsMfaFactorUnEnrolledEnabled <p>启用MFA因子已解绑通知邮件(对齐Supabase MAILER_NOTIFICATIONS_MFA_FACTOR_UNENROLLED_ENABLED)</p>
     * @param string $MailerUrlPathsConfirmation <p>确认邮件回跳URL相对路径</p>
     * @param string $MailerUrlPathsEmailChange <p>邮箱变更邮件回跳URL相对路径</p>
     * @param string $MailerUrlPathsInvite <p>邀请邮件回跳URL相对路径</p>
     * @param string $MailerUrlPathsRecovery <p>密码恢复邮件回跳URL相对路径</p>
     * @param integer $PasswordMinLength <p>密码最短长度</p>
     * @param string $PasswordRequiredCharacters <p>密码必需字符类别</p>
     * @param integer $RateLimitAnonymousUsers <p>匿名用户请求上限</p>
     * @param integer $RateLimitEmailSent <p>每小时发信上限</p>
     * @param integer $RateLimitOtp <p>每小时OTP上限</p>
     * @param integer $RateLimitSmsSent <p>每小时发短信上限</p>
     * @param integer $RateLimitTokenRefresh <p>5分钟token refresh上限</p>
     * @param integer $RateLimitVerify <p>5分钟verify上限</p>
     * @param boolean $SamlAllowEncryptedAssertions <p>允许加密断言</p>
     * @param boolean $SamlEnabled <p>启用SAML</p>
     * @param string $SamlExternalUrl <p>SAML对外URL</p>
     * @param boolean $SecurityCaptchaEnabled <p>启用CAPTCHA</p>
     * @param string $SecurityCaptchaProvider <p>CAPTCHA提供商(hcaptcha/turnstile)</p>
     * @param string $SecurityCaptchaSecret <p>CAPTCHA密钥(敏感)</p>
     * @param boolean $SecurityManualLinkingEnabled <p>允许手动绑定identity</p>
     * @param integer $SecurityRefreshTokenReuseInterval <p>refresh token复用窗口(秒)</p>
     * @param boolean $SecurityUpdatePwdReAuth <p>SecurityUpdatePwdReAuth</p>
     * @param string $SiteUrl <p>主站URL</p>
     * @param boolean $SmsAUTOCONFIRM <p>是否免短信验证直接确认手机号</p>
     * @param integer $SmsMaxFrequency <p>同一手机号最短发信间隔(秒)</p>
     * @param integer $SmsOtpExp <p>短信OTP过期时间(秒)</p>
     * @param integer $SmsOtpLength <p>短信OTP长度</p>
     * @param string $SmsProvider <p>短信服务商(twilio/messagebird/textlocal/vonage等)</p>
     * @param string $SmsTestOtp <p>测试用固定OTP(手机号:验证码,多个逗号分隔)</p>
     * @param string $SmtpAdminEmail <p>SMTP管理员邮箱</p>
     * @param string $SmtpHeaders <p>自定义SMTP头(JSON)</p>
     * @param string $SmtpHost <p>SMTP主机</p>
     * @param boolean $SmtpLoggingEnabled <p>SMTP日志</p>
     * @param integer $SmtpMaxFrequency <p>最短发信间隔(秒)</p>
     * @param string $SmtpPass <p>SMTP密码(敏感)</p>
     * @param integer $SmtpPort <p>SMTP端口</p>
     * @param string $SmtpSenderName <p>发件人名称</p>
     * @param string $SmtpUser <p>SMTP用户</p>
     * @param string $UriAllowList <p>重定向白名单(CSV)</p>
     * @param boolean $SecurityUpdatePwdCurrentPwd <p>更新时需要输入当前密码</p>
     * @param boolean $ExternalAppleEmailOptional <p>允许没有电子邮件地址的用户使用</p>
     * @param string $SmsTestOtpValidUntil <p>测试OTP有效期截止时间</p>
     * @param string $SmsBYOAuthType <p>BYO短信授权方式(secret_key=自填密钥,默认;assume_role=CAM策略授权,仅腾讯云,发送时按envID取STS临时凭证,无需托管密钥)</p>
     * @param string $SmsBYOSecretId <p>BYO短信 SecretId(阿里云为AccessKey ID;auth_type=secret_key时必填,明文存储可回显)</p>
     * @param string $SmsBYOSecretKey <p>BYO短信 SecretKey(阿里云为AccessKey Secret;敏感,加密落库,回读掩码)</p>
     * @param string $SmsBYOCredentialKeyId <p>BYO短信凭据keyID(凭据管理服务托管密钥的引用,与自填密钥二选一)</p>
     * @param string $SmsBYOSdkAppId <p>腾讯云短信 SDK AppId(仅腾讯云;阿里云无需填写)</p>
     * @param string $SmsBYOSignName <p>短信签名(腾讯云/阿里云通用)</p>
     * @param string $SmsBYOTemplateId <p>短信模板ID(阿里云填模板CODE;模板变量固定为${code})</p>
     * @param string $SmsBYOSenderId <p>短信SenderId(可选,仅腾讯云国际/港澳台短信,国内必须为空)</p>
     * @param string $SmsBYOTemplateExtendParam <p>当短信自定义模板含多个占位符时，平台只负责生成验证码值，其余占位符由调用方在此提供。  无需提供验证码对应的占位的值，验证码由云开发平台侧生成。 如果是命名占位的服务商的短信模板，这里的参数按照需要对应的占位的key和value，会按照对应的key和value在发送短信时，填充到模板中。 如果是序号占位的服务商的短信模板，这里的参数不需要key, 只需要填写对应的value, 会按照填写的顺序依次填充到模板中。</p><p>参数格式：必须是json类型的字符串</p>
     * @param string $SmsBYOType <p>短信验证码发送通道类型。</p><p>枚举值：</p><ul><li>template： 自定义短信模板配置，需要配置对应的短信服务商使用<br>腾讯云 · 凭据管理服务托管（keyID(云开发平台-扩展功能-授权管理界面获取， 如果不填会默认创建一个key) + ak/sk）<br>&quot;Config&quot;: {<br>  &quot;SmsBYOType&quot;: &quot;template&quot;,<br>  &quot;SmsProvider&quot;: &quot;tencent&quot;,<br>  &quot;SmsBYOAuthType&quot;: &quot;secret_key&quot;,<br>  &quot;SmsBYOSdkAppId&quot;: &quot;1400000000&quot;,<br>  &quot;SmsBYOSignName&quot;: &quot;签名&quot;,<br>  &quot;SmsBYOTemplateId&quot;: &quot;123456&quot;,<br>  &quot;SmsBYOCredentialKeyId&quot;: &quot;smsLoginKey_tencent_cn&quot;,<br>  &quot;SmsBYOSecretId&quot;: &quot;AKID-xxx&quot;,<br>  &quot;SmsBYOSecretKey&quot;: &quot;sk-xxx&quot;<br>}<br>腾讯云 · CAM 策略授权（仅限同一个uin账号下）<br>&quot;Config&quot;: {<br>  &quot;SmsBYOType&quot;: &quot;template&quot;,<br>  &quot;SmsProvider&quot;: &quot;tencent&quot;,<br>  &quot;SmsBYOAuthType&quot;: &quot;assume_role&quot;,<br>  &quot;SmsBYOSdkAppId&quot;: &quot;1400000000&quot;,<br>  &quot;SmsBYOSignName&quot;: &quot;签名&quot;,<br>  &quot;SmsBYOTemplateId&quot;: &quot;123456&quot;<br>}</li><li>function： 使用云函数作为短信发送通道，需配合 CloudFunction 参数使用</li></ul>
     * @param string $SmsBYOFunctionName <p>发送验证码的云函数名，当前仅支持 SendVerificationCode。</p><p>函数入参：</p><ul><li>Mobile：字符串（手机号，连续 E.164 格式，如 +8613800000000）</li><li>VerificationCode：字符串（验证码，如 123456）</li></ul><p>函数返回值：</p><ul><li>ErrorCode：int（0 表示成功，非 0 表示失败）</li><li>ErrorMessage：字符串（ErrorCode 非 0 时返回错误信息）</li></ul>
     * @param boolean $ExternalGoogleEnabled <p>Google 登录总开关。默认 false。关闭后 /authorize?provider=google 与 signInWithIdToken（google issuer）均不可用</p>
     * @param string $ExternalGoogleClientId <p>Google Cloud Console 创建的 OAuth Client ID（通常是 xxx.apps.googleusercontent.com）。</p>
     * @param string $ExternalGoogleSecret <p>Google Client Id对应的Client Secret（GOCSPX- 前缀）。</p>
     * @param string $ExternalGoogleAdditionalClientIds <p>Google附加的Client ID。<br>在主 Client ID 之外，追加该 provider 可接受的其他 Client ID，用于 id_token 的 aud 校验白名单。仅 grant_type=id_token 登录（原生 SDK 登录）；授权码流程只用主 Client ID。<br>使用场景：<br>Web / iOS / Android 在 Google Cloud Console 是三个独立 OAuth Client，client_id 各不相同。原生端用 Google SDK 登录拿到的 id_token，其 aud 是平台自己的 client_id，不是 Web 端的。不配则报 Unacceptable audience in id_token。</p>
     * @param boolean $ExternalGoogleSkipNonceCheck <p>Google跳过 OIDC id_token 的 nonce 校验。默认 false。仅当第三方端自身不回传 nonce 时才开，开启会削弱重放防护，生产不建议</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("CustomOauthEnabled",$param) and $param["CustomOauthEnabled"] !== null) {
            $this->CustomOauthEnabled = $param["CustomOauthEnabled"];
        }

        if (array_key_exists("DisableSignup",$param) and $param["DisableSignup"] !== null) {
            $this->DisableSignup = $param["DisableSignup"];
        }

        if (array_key_exists("ExternalAnonymousUsersEnabled",$param) and $param["ExternalAnonymousUsersEnabled"] !== null) {
            $this->ExternalAnonymousUsersEnabled = $param["ExternalAnonymousUsersEnabled"];
        }

        if (array_key_exists("ExternalAppleAdditionalClientIds",$param) and $param["ExternalAppleAdditionalClientIds"] !== null) {
            $this->ExternalAppleAdditionalClientIds = $param["ExternalAppleAdditionalClientIds"];
        }

        if (array_key_exists("ExternalAppleClientId",$param) and $param["ExternalAppleClientId"] !== null) {
            $this->ExternalAppleClientId = $param["ExternalAppleClientId"];
        }

        if (array_key_exists("ExternalAppleEnabled",$param) and $param["ExternalAppleEnabled"] !== null) {
            $this->ExternalAppleEnabled = $param["ExternalAppleEnabled"];
        }

        if (array_key_exists("ExternalAppleSecret",$param) and $param["ExternalAppleSecret"] !== null) {
            $this->ExternalAppleSecret = $param["ExternalAppleSecret"];
        }

        if (array_key_exists("ExternalEmailEnabled",$param) and $param["ExternalEmailEnabled"] !== null) {
            $this->ExternalEmailEnabled = $param["ExternalEmailEnabled"];
        }

        if (array_key_exists("ExternalEmailMagicLinkEnabled",$param) and $param["ExternalEmailMagicLinkEnabled"] !== null) {
            $this->ExternalEmailMagicLinkEnabled = $param["ExternalEmailMagicLinkEnabled"];
        }

        if (array_key_exists("ExternalGithubClientId",$param) and $param["ExternalGithubClientId"] !== null) {
            $this->ExternalGithubClientId = $param["ExternalGithubClientId"];
        }

        if (array_key_exists("ExternalGithubEnabled",$param) and $param["ExternalGithubEnabled"] !== null) {
            $this->ExternalGithubEnabled = $param["ExternalGithubEnabled"];
        }

        if (array_key_exists("ExternalGithubSecret",$param) and $param["ExternalGithubSecret"] !== null) {
            $this->ExternalGithubSecret = $param["ExternalGithubSecret"];
        }

        if (array_key_exists("ExternalPhoneEnabled",$param) and $param["ExternalPhoneEnabled"] !== null) {
            $this->ExternalPhoneEnabled = $param["ExternalPhoneEnabled"];
        }

        if (array_key_exists("ExternalRedirectUrl",$param) and $param["ExternalRedirectUrl"] !== null) {
            $this->ExternalRedirectUrl = $param["ExternalRedirectUrl"];
        }

        if (array_key_exists("JwtExp",$param) and $param["JwtExp"] !== null) {
            $this->JwtExp = $param["JwtExp"];
        }

        if (array_key_exists("MailerAllowUnverifiedEmailSignIns",$param) and $param["MailerAllowUnverifiedEmailSignIns"] !== null) {
            $this->MailerAllowUnverifiedEmailSignIns = $param["MailerAllowUnverifiedEmailSignIns"];
        }

        if (array_key_exists("MailerAUTOCONFIRM",$param) and $param["MailerAUTOCONFIRM"] !== null) {
            $this->MailerAUTOCONFIRM = $param["MailerAUTOCONFIRM"];
        }

        if (array_key_exists("MailerOtpExp",$param) and $param["MailerOtpExp"] !== null) {
            $this->MailerOtpExp = $param["MailerOtpExp"];
        }

        if (array_key_exists("MailerOtpLength",$param) and $param["MailerOtpLength"] !== null) {
            $this->MailerOtpLength = $param["MailerOtpLength"];
        }

        if (array_key_exists("MailerSecureEmailChangeEnabled",$param) and $param["MailerSecureEmailChangeEnabled"] !== null) {
            $this->MailerSecureEmailChangeEnabled = $param["MailerSecureEmailChangeEnabled"];
        }

        if (array_key_exists("MailerSubjectsConfirmation",$param) and $param["MailerSubjectsConfirmation"] !== null) {
            $this->MailerSubjectsConfirmation = $param["MailerSubjectsConfirmation"];
        }

        if (array_key_exists("MailerSubjectsEmailChange",$param) and $param["MailerSubjectsEmailChange"] !== null) {
            $this->MailerSubjectsEmailChange = $param["MailerSubjectsEmailChange"];
        }

        if (array_key_exists("MailerSubjectsInvite",$param) and $param["MailerSubjectsInvite"] !== null) {
            $this->MailerSubjectsInvite = $param["MailerSubjectsInvite"];
        }

        if (array_key_exists("MailerSubjectsMagicLink",$param) and $param["MailerSubjectsMagicLink"] !== null) {
            $this->MailerSubjectsMagicLink = $param["MailerSubjectsMagicLink"];
        }

        if (array_key_exists("MailerSubjectsREAUTHENTICATION",$param) and $param["MailerSubjectsREAUTHENTICATION"] !== null) {
            $this->MailerSubjectsREAUTHENTICATION = $param["MailerSubjectsREAUTHENTICATION"];
        }

        if (array_key_exists("MailerSubjectsRecovery",$param) and $param["MailerSubjectsRecovery"] !== null) {
            $this->MailerSubjectsRecovery = $param["MailerSubjectsRecovery"];
        }

        if (array_key_exists("MailerSubjectsPasswordChangedNotification",$param) and $param["MailerSubjectsPasswordChangedNotification"] !== null) {
            $this->MailerSubjectsPasswordChangedNotification = $param["MailerSubjectsPasswordChangedNotification"];
        }

        if (array_key_exists("MailerSubjectsEmailChangedNotification",$param) and $param["MailerSubjectsEmailChangedNotification"] !== null) {
            $this->MailerSubjectsEmailChangedNotification = $param["MailerSubjectsEmailChangedNotification"];
        }

        if (array_key_exists("MailerSubjectsPhoneChangedNotification",$param) and $param["MailerSubjectsPhoneChangedNotification"] !== null) {
            $this->MailerSubjectsPhoneChangedNotification = $param["MailerSubjectsPhoneChangedNotification"];
        }

        if (array_key_exists("MailerSubjectsIdentityLinkedNotification",$param) and $param["MailerSubjectsIdentityLinkedNotification"] !== null) {
            $this->MailerSubjectsIdentityLinkedNotification = $param["MailerSubjectsIdentityLinkedNotification"];
        }

        if (array_key_exists("MailerSubjectsIdentityUnLinkedNotification",$param) and $param["MailerSubjectsIdentityUnLinkedNotification"] !== null) {
            $this->MailerSubjectsIdentityUnLinkedNotification = $param["MailerSubjectsIdentityUnLinkedNotification"];
        }

        if (array_key_exists("MailerSubjectsMfaFactorEnrolledNotification",$param) and $param["MailerSubjectsMfaFactorEnrolledNotification"] !== null) {
            $this->MailerSubjectsMfaFactorEnrolledNotification = $param["MailerSubjectsMfaFactorEnrolledNotification"];
        }

        if (array_key_exists("MailerSubjectsMfaFactorUnEnrolledNotification",$param) and $param["MailerSubjectsMfaFactorUnEnrolledNotification"] !== null) {
            $this->MailerSubjectsMfaFactorUnEnrolledNotification = $param["MailerSubjectsMfaFactorUnEnrolledNotification"];
        }

        if (array_key_exists("MailerTemplatesConfirmationContent",$param) and $param["MailerTemplatesConfirmationContent"] !== null) {
            $this->MailerTemplatesConfirmationContent = $param["MailerTemplatesConfirmationContent"];
        }

        if (array_key_exists("MailerTemplatesEmailChangeContent",$param) and $param["MailerTemplatesEmailChangeContent"] !== null) {
            $this->MailerTemplatesEmailChangeContent = $param["MailerTemplatesEmailChangeContent"];
        }

        if (array_key_exists("MailerTemplatesInviteContent",$param) and $param["MailerTemplatesInviteContent"] !== null) {
            $this->MailerTemplatesInviteContent = $param["MailerTemplatesInviteContent"];
        }

        if (array_key_exists("MailerTemplatesMagicLinkContent",$param) and $param["MailerTemplatesMagicLinkContent"] !== null) {
            $this->MailerTemplatesMagicLinkContent = $param["MailerTemplatesMagicLinkContent"];
        }

        if (array_key_exists("MailerTemplatesREAUTHENTICATIONContent",$param) and $param["MailerTemplatesREAUTHENTICATIONContent"] !== null) {
            $this->MailerTemplatesREAUTHENTICATIONContent = $param["MailerTemplatesREAUTHENTICATIONContent"];
        }

        if (array_key_exists("MailerTemplatesRecoveryContent",$param) and $param["MailerTemplatesRecoveryContent"] !== null) {
            $this->MailerTemplatesRecoveryContent = $param["MailerTemplatesRecoveryContent"];
        }

        if (array_key_exists("MailerTemplatesPasswordChangedNotificationContent",$param) and $param["MailerTemplatesPasswordChangedNotificationContent"] !== null) {
            $this->MailerTemplatesPasswordChangedNotificationContent = $param["MailerTemplatesPasswordChangedNotificationContent"];
        }

        if (array_key_exists("MailerTemplatesEmailChangedNotificationContent",$param) and $param["MailerTemplatesEmailChangedNotificationContent"] !== null) {
            $this->MailerTemplatesEmailChangedNotificationContent = $param["MailerTemplatesEmailChangedNotificationContent"];
        }

        if (array_key_exists("MailerTemplatesPhoneChangedNotificationContent",$param) and $param["MailerTemplatesPhoneChangedNotificationContent"] !== null) {
            $this->MailerTemplatesPhoneChangedNotificationContent = $param["MailerTemplatesPhoneChangedNotificationContent"];
        }

        if (array_key_exists("MailerTemplatesIdentityLinkedNotificationContent",$param) and $param["MailerTemplatesIdentityLinkedNotificationContent"] !== null) {
            $this->MailerTemplatesIdentityLinkedNotificationContent = $param["MailerTemplatesIdentityLinkedNotificationContent"];
        }

        if (array_key_exists("MailerTemplatesIdentityUnLinkedNotificationContent",$param) and $param["MailerTemplatesIdentityUnLinkedNotificationContent"] !== null) {
            $this->MailerTemplatesIdentityUnLinkedNotificationContent = $param["MailerTemplatesIdentityUnLinkedNotificationContent"];
        }

        if (array_key_exists("MailerTemplatesMfaFactorEnrolledNotificationContent",$param) and $param["MailerTemplatesMfaFactorEnrolledNotificationContent"] !== null) {
            $this->MailerTemplatesMfaFactorEnrolledNotificationContent = $param["MailerTemplatesMfaFactorEnrolledNotificationContent"];
        }

        if (array_key_exists("MailerTemplatesMfaFactorUnEnrolledNotificationContent",$param) and $param["MailerTemplatesMfaFactorUnEnrolledNotificationContent"] !== null) {
            $this->MailerTemplatesMfaFactorUnEnrolledNotificationContent = $param["MailerTemplatesMfaFactorUnEnrolledNotificationContent"];
        }

        if (array_key_exists("MailerNotificationsPasswordChangedEnabled",$param) and $param["MailerNotificationsPasswordChangedEnabled"] !== null) {
            $this->MailerNotificationsPasswordChangedEnabled = $param["MailerNotificationsPasswordChangedEnabled"];
        }

        if (array_key_exists("MailerNotificationsEmailChangedEnabled",$param) and $param["MailerNotificationsEmailChangedEnabled"] !== null) {
            $this->MailerNotificationsEmailChangedEnabled = $param["MailerNotificationsEmailChangedEnabled"];
        }

        if (array_key_exists("MailerNotificationsPhoneChangedEnabled",$param) and $param["MailerNotificationsPhoneChangedEnabled"] !== null) {
            $this->MailerNotificationsPhoneChangedEnabled = $param["MailerNotificationsPhoneChangedEnabled"];
        }

        if (array_key_exists("MailerNotificationsIdentityLinkedEnabled",$param) and $param["MailerNotificationsIdentityLinkedEnabled"] !== null) {
            $this->MailerNotificationsIdentityLinkedEnabled = $param["MailerNotificationsIdentityLinkedEnabled"];
        }

        if (array_key_exists("MailerNotificationsIdentityUnLinkedEnabled",$param) and $param["MailerNotificationsIdentityUnLinkedEnabled"] !== null) {
            $this->MailerNotificationsIdentityUnLinkedEnabled = $param["MailerNotificationsIdentityUnLinkedEnabled"];
        }

        if (array_key_exists("MailerNotificationsMfaFactorEnrolledEnabled",$param) and $param["MailerNotificationsMfaFactorEnrolledEnabled"] !== null) {
            $this->MailerNotificationsMfaFactorEnrolledEnabled = $param["MailerNotificationsMfaFactorEnrolledEnabled"];
        }

        if (array_key_exists("MailerNotificationsMfaFactorUnEnrolledEnabled",$param) and $param["MailerNotificationsMfaFactorUnEnrolledEnabled"] !== null) {
            $this->MailerNotificationsMfaFactorUnEnrolledEnabled = $param["MailerNotificationsMfaFactorUnEnrolledEnabled"];
        }

        if (array_key_exists("MailerUrlPathsConfirmation",$param) and $param["MailerUrlPathsConfirmation"] !== null) {
            $this->MailerUrlPathsConfirmation = $param["MailerUrlPathsConfirmation"];
        }

        if (array_key_exists("MailerUrlPathsEmailChange",$param) and $param["MailerUrlPathsEmailChange"] !== null) {
            $this->MailerUrlPathsEmailChange = $param["MailerUrlPathsEmailChange"];
        }

        if (array_key_exists("MailerUrlPathsInvite",$param) and $param["MailerUrlPathsInvite"] !== null) {
            $this->MailerUrlPathsInvite = $param["MailerUrlPathsInvite"];
        }

        if (array_key_exists("MailerUrlPathsRecovery",$param) and $param["MailerUrlPathsRecovery"] !== null) {
            $this->MailerUrlPathsRecovery = $param["MailerUrlPathsRecovery"];
        }

        if (array_key_exists("PasswordMinLength",$param) and $param["PasswordMinLength"] !== null) {
            $this->PasswordMinLength = $param["PasswordMinLength"];
        }

        if (array_key_exists("PasswordRequiredCharacters",$param) and $param["PasswordRequiredCharacters"] !== null) {
            $this->PasswordRequiredCharacters = $param["PasswordRequiredCharacters"];
        }

        if (array_key_exists("RateLimitAnonymousUsers",$param) and $param["RateLimitAnonymousUsers"] !== null) {
            $this->RateLimitAnonymousUsers = $param["RateLimitAnonymousUsers"];
        }

        if (array_key_exists("RateLimitEmailSent",$param) and $param["RateLimitEmailSent"] !== null) {
            $this->RateLimitEmailSent = $param["RateLimitEmailSent"];
        }

        if (array_key_exists("RateLimitOtp",$param) and $param["RateLimitOtp"] !== null) {
            $this->RateLimitOtp = $param["RateLimitOtp"];
        }

        if (array_key_exists("RateLimitSmsSent",$param) and $param["RateLimitSmsSent"] !== null) {
            $this->RateLimitSmsSent = $param["RateLimitSmsSent"];
        }

        if (array_key_exists("RateLimitTokenRefresh",$param) and $param["RateLimitTokenRefresh"] !== null) {
            $this->RateLimitTokenRefresh = $param["RateLimitTokenRefresh"];
        }

        if (array_key_exists("RateLimitVerify",$param) and $param["RateLimitVerify"] !== null) {
            $this->RateLimitVerify = $param["RateLimitVerify"];
        }

        if (array_key_exists("SamlAllowEncryptedAssertions",$param) and $param["SamlAllowEncryptedAssertions"] !== null) {
            $this->SamlAllowEncryptedAssertions = $param["SamlAllowEncryptedAssertions"];
        }

        if (array_key_exists("SamlEnabled",$param) and $param["SamlEnabled"] !== null) {
            $this->SamlEnabled = $param["SamlEnabled"];
        }

        if (array_key_exists("SamlExternalUrl",$param) and $param["SamlExternalUrl"] !== null) {
            $this->SamlExternalUrl = $param["SamlExternalUrl"];
        }

        if (array_key_exists("SecurityCaptchaEnabled",$param) and $param["SecurityCaptchaEnabled"] !== null) {
            $this->SecurityCaptchaEnabled = $param["SecurityCaptchaEnabled"];
        }

        if (array_key_exists("SecurityCaptchaProvider",$param) and $param["SecurityCaptchaProvider"] !== null) {
            $this->SecurityCaptchaProvider = $param["SecurityCaptchaProvider"];
        }

        if (array_key_exists("SecurityCaptchaSecret",$param) and $param["SecurityCaptchaSecret"] !== null) {
            $this->SecurityCaptchaSecret = $param["SecurityCaptchaSecret"];
        }

        if (array_key_exists("SecurityManualLinkingEnabled",$param) and $param["SecurityManualLinkingEnabled"] !== null) {
            $this->SecurityManualLinkingEnabled = $param["SecurityManualLinkingEnabled"];
        }

        if (array_key_exists("SecurityRefreshTokenReuseInterval",$param) and $param["SecurityRefreshTokenReuseInterval"] !== null) {
            $this->SecurityRefreshTokenReuseInterval = $param["SecurityRefreshTokenReuseInterval"];
        }

        if (array_key_exists("SecurityUpdatePwdReAuth",$param) and $param["SecurityUpdatePwdReAuth"] !== null) {
            $this->SecurityUpdatePwdReAuth = $param["SecurityUpdatePwdReAuth"];
        }

        if (array_key_exists("SiteUrl",$param) and $param["SiteUrl"] !== null) {
            $this->SiteUrl = $param["SiteUrl"];
        }

        if (array_key_exists("SmsAUTOCONFIRM",$param) and $param["SmsAUTOCONFIRM"] !== null) {
            $this->SmsAUTOCONFIRM = $param["SmsAUTOCONFIRM"];
        }

        if (array_key_exists("SmsMaxFrequency",$param) and $param["SmsMaxFrequency"] !== null) {
            $this->SmsMaxFrequency = $param["SmsMaxFrequency"];
        }

        if (array_key_exists("SmsOtpExp",$param) and $param["SmsOtpExp"] !== null) {
            $this->SmsOtpExp = $param["SmsOtpExp"];
        }

        if (array_key_exists("SmsOtpLength",$param) and $param["SmsOtpLength"] !== null) {
            $this->SmsOtpLength = $param["SmsOtpLength"];
        }

        if (array_key_exists("SmsProvider",$param) and $param["SmsProvider"] !== null) {
            $this->SmsProvider = $param["SmsProvider"];
        }

        if (array_key_exists("SmsTestOtp",$param) and $param["SmsTestOtp"] !== null) {
            $this->SmsTestOtp = $param["SmsTestOtp"];
        }

        if (array_key_exists("SmtpAdminEmail",$param) and $param["SmtpAdminEmail"] !== null) {
            $this->SmtpAdminEmail = $param["SmtpAdminEmail"];
        }

        if (array_key_exists("SmtpHeaders",$param) and $param["SmtpHeaders"] !== null) {
            $this->SmtpHeaders = $param["SmtpHeaders"];
        }

        if (array_key_exists("SmtpHost",$param) and $param["SmtpHost"] !== null) {
            $this->SmtpHost = $param["SmtpHost"];
        }

        if (array_key_exists("SmtpLoggingEnabled",$param) and $param["SmtpLoggingEnabled"] !== null) {
            $this->SmtpLoggingEnabled = $param["SmtpLoggingEnabled"];
        }

        if (array_key_exists("SmtpMaxFrequency",$param) and $param["SmtpMaxFrequency"] !== null) {
            $this->SmtpMaxFrequency = $param["SmtpMaxFrequency"];
        }

        if (array_key_exists("SmtpPass",$param) and $param["SmtpPass"] !== null) {
            $this->SmtpPass = $param["SmtpPass"];
        }

        if (array_key_exists("SmtpPort",$param) and $param["SmtpPort"] !== null) {
            $this->SmtpPort = $param["SmtpPort"];
        }

        if (array_key_exists("SmtpSenderName",$param) and $param["SmtpSenderName"] !== null) {
            $this->SmtpSenderName = $param["SmtpSenderName"];
        }

        if (array_key_exists("SmtpUser",$param) and $param["SmtpUser"] !== null) {
            $this->SmtpUser = $param["SmtpUser"];
        }

        if (array_key_exists("UriAllowList",$param) and $param["UriAllowList"] !== null) {
            $this->UriAllowList = $param["UriAllowList"];
        }

        if (array_key_exists("SecurityUpdatePwdCurrentPwd",$param) and $param["SecurityUpdatePwdCurrentPwd"] !== null) {
            $this->SecurityUpdatePwdCurrentPwd = $param["SecurityUpdatePwdCurrentPwd"];
        }

        if (array_key_exists("ExternalAppleEmailOptional",$param) and $param["ExternalAppleEmailOptional"] !== null) {
            $this->ExternalAppleEmailOptional = $param["ExternalAppleEmailOptional"];
        }

        if (array_key_exists("SmsTestOtpValidUntil",$param) and $param["SmsTestOtpValidUntil"] !== null) {
            $this->SmsTestOtpValidUntil = $param["SmsTestOtpValidUntil"];
        }

        if (array_key_exists("SmsBYOAuthType",$param) and $param["SmsBYOAuthType"] !== null) {
            $this->SmsBYOAuthType = $param["SmsBYOAuthType"];
        }

        if (array_key_exists("SmsBYOSecretId",$param) and $param["SmsBYOSecretId"] !== null) {
            $this->SmsBYOSecretId = $param["SmsBYOSecretId"];
        }

        if (array_key_exists("SmsBYOSecretKey",$param) and $param["SmsBYOSecretKey"] !== null) {
            $this->SmsBYOSecretKey = $param["SmsBYOSecretKey"];
        }

        if (array_key_exists("SmsBYOCredentialKeyId",$param) and $param["SmsBYOCredentialKeyId"] !== null) {
            $this->SmsBYOCredentialKeyId = $param["SmsBYOCredentialKeyId"];
        }

        if (array_key_exists("SmsBYOSdkAppId",$param) and $param["SmsBYOSdkAppId"] !== null) {
            $this->SmsBYOSdkAppId = $param["SmsBYOSdkAppId"];
        }

        if (array_key_exists("SmsBYOSignName",$param) and $param["SmsBYOSignName"] !== null) {
            $this->SmsBYOSignName = $param["SmsBYOSignName"];
        }

        if (array_key_exists("SmsBYOTemplateId",$param) and $param["SmsBYOTemplateId"] !== null) {
            $this->SmsBYOTemplateId = $param["SmsBYOTemplateId"];
        }

        if (array_key_exists("SmsBYOSenderId",$param) and $param["SmsBYOSenderId"] !== null) {
            $this->SmsBYOSenderId = $param["SmsBYOSenderId"];
        }

        if (array_key_exists("SmsBYOTemplateExtendParam",$param) and $param["SmsBYOTemplateExtendParam"] !== null) {
            $this->SmsBYOTemplateExtendParam = $param["SmsBYOTemplateExtendParam"];
        }

        if (array_key_exists("SmsBYOType",$param) and $param["SmsBYOType"] !== null) {
            $this->SmsBYOType = $param["SmsBYOType"];
        }

        if (array_key_exists("SmsBYOFunctionName",$param) and $param["SmsBYOFunctionName"] !== null) {
            $this->SmsBYOFunctionName = $param["SmsBYOFunctionName"];
        }

        if (array_key_exists("ExternalGoogleEnabled",$param) and $param["ExternalGoogleEnabled"] !== null) {
            $this->ExternalGoogleEnabled = $param["ExternalGoogleEnabled"];
        }

        if (array_key_exists("ExternalGoogleClientId",$param) and $param["ExternalGoogleClientId"] !== null) {
            $this->ExternalGoogleClientId = $param["ExternalGoogleClientId"];
        }

        if (array_key_exists("ExternalGoogleSecret",$param) and $param["ExternalGoogleSecret"] !== null) {
            $this->ExternalGoogleSecret = $param["ExternalGoogleSecret"];
        }

        if (array_key_exists("ExternalGoogleAdditionalClientIds",$param) and $param["ExternalGoogleAdditionalClientIds"] !== null) {
            $this->ExternalGoogleAdditionalClientIds = $param["ExternalGoogleAdditionalClientIds"];
        }

        if (array_key_exists("ExternalGoogleSkipNonceCheck",$param) and $param["ExternalGoogleSkipNonceCheck"] !== null) {
            $this->ExternalGoogleSkipNonceCheck = $param["ExternalGoogleSkipNonceCheck"];
        }
    }
}
