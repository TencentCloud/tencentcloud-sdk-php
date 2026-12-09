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
 * @method boolean getExternalPhoneEnabled() 获取<p>启用手机号登录</p>
 * @method void setExternalPhoneEnabled(boolean $ExternalPhoneEnabled) 设置<p>启用手机号登录</p>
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
 * @method boolean getSmsAUTOCONFIRM() 获取<p>是否免短信验证直接确认手机号</p>
 * @method void setSmsAUTOCONFIRM(boolean $SmsAUTOCONFIRM) 设置<p>是否免短信验证直接确认手机号</p>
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
     * @var boolean <p>启用手机号登录</p>
     */
    public $ExternalPhoneEnabled;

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
     * @var boolean <p>是否免短信验证直接确认手机号</p>
     */
    public $SmsAUTOCONFIRM;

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
     * @param boolean $ExternalPhoneEnabled <p>启用手机号登录</p>
     * @param boolean $MailerAllowUnverifiedEmailSignIns <p>允许未验证邮箱登录</p>
     * @param boolean $MailerAUTOCONFIRM <p>免邮箱验证</p>
     * @param integer $MailerOtpExp <p>邮件OTP过期(秒)</p>
     * @param integer $MailerOtpLength <p>邮件OTP长度</p>
     * @param boolean $MailerSecureEmailChangeEnabled <p>安全邮箱变更</p>
     * @param integer $RateLimitAnonymousUsers <p>匿名用户请求上限</p>
     * @param integer $RateLimitEmailSent <p>每小时发信上限</p>
     * @param integer $RateLimitOtp <p>每小时OTP上限</p>
     * @param integer $RateLimitSmsSent <p>每小时发短信上限</p>
     * @param integer $RateLimitTokenRefresh <p>5分钟token refresh上限</p>
     * @param integer $RateLimitVerify <p>5分钟verify上限</p>
     * @param boolean $SmsAUTOCONFIRM <p>是否免短信验证直接确认手机号</p>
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

        if (array_key_exists("ExternalPhoneEnabled",$param) and $param["ExternalPhoneEnabled"] !== null) {
            $this->ExternalPhoneEnabled = $param["ExternalPhoneEnabled"];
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

        if (array_key_exists("SmsAUTOCONFIRM",$param) and $param["SmsAUTOCONFIRM"] !== null) {
            $this->SmsAUTOCONFIRM = $param["SmsAUTOCONFIRM"];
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
