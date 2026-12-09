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
 * ModifyCustomAuthProvider请求参数结构体
 *
 * @method string getEnvId() 获取<p>环境id</p>
 * @method void setEnvId(string $EnvId) 设置<p>环境id</p>
 * @method string getIdentifier() 获取<p>Provider标识，oautha2或者oidc类型必须以custom:开头。最大 128 字符。SAML 创建时建议始终传 Identifier，如果不传，删除SAML类型只能拿 Id（UUID）去删，如果SAMLIdentifier这样响应有、回传可删，形成闭环。</p>
 * @method void setIdentifier(string $Identifier) 设置<p>Provider标识，oautha2或者oidc类型必须以custom:开头。最大 128 字符。SAML 创建时建议始终传 Identifier，如果不传，删除SAML类型只能拿 Id（UUID）去删，如果SAMLIdentifier这样响应有、回传可删，形成闭环。</p>
 * @method string getName() 获取<p>展示名。最大 128 字符。</p>
 * @method void setName(string $Name) 设置<p>展示名。最大 128 字符。</p>
 * @method string getClientId() 获取<p>OAuth client id</p>
 * @method void setClientId(string $ClientId) 设置<p>OAuth client id</p>
 * @method string getClientSecret() 获取<p>OAuth client secret(明文；响应中永不出现)。最大 512 字符。</p>
 * @method void setClientSecret(string $ClientSecret) 设置<p>OAuth client secret(明文；响应中永不出现)。最大 512 字符。</p>
 * @method array getAcceptableClientIds() 获取<p>OIDC多audience。最多支持 100 个。</p>
 * @method void setAcceptableClientIds(array $AcceptableClientIds) 设置<p>OIDC多audience。最多支持 100 个。</p>
 * @method array getScopes() 获取<p>请求scope</p>
 * @method void setScopes(array $Scopes) 设置<p>请求scope</p>
 * @method boolean getPKCEEnabled() 获取<p>PKCEEnabled</p>
 * @method void setPKCEEnabled(boolean $PKCEEnabled) 设置<p>PKCEEnabled</p>
 * @method string getAttributeMapping() 获取<p>用户属性映射规则。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;email&quot;:&quot;$.email&quot;}</p>
 * @method void setAttributeMapping(string $AttributeMapping) 设置<p>用户属性映射规则。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;email&quot;:&quot;$.email&quot;}</p>
 * @method array getCustomClaimsAllowList() 获取<p>把指定 claim 透传进 JWT 的 custom_claims，供 RLS 策略使用</p>
 * @method void setCustomClaimsAllowList(array $CustomClaimsAllowList) 设置<p>把指定 claim 透传进 JWT 的 custom_claims，供 RLS 策略使用</p>
 * @method string getAuthorizationParams() 获取<p>额外授权查询参数。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;prompt&quot;:&quot;consent&quot;}</p>
 * @method void setAuthorizationParams(string $AuthorizationParams) 设置<p>额外授权查询参数。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;prompt&quot;:&quot;consent&quot;}</p>
 * @method boolean getEnabled() 获取<p>启停开关</p>
 * @method void setEnabled(boolean $Enabled) 设置<p>启停开关</p>
 * @method boolean getEmailOptional() 获取<p>允许不返回email</p>
 * @method void setEmailOptional(boolean $EmailOptional) 设置<p>允许不返回email</p>
 * @method string getIssuer() 获取<p>OIDC Issuer(仅oidc)。最大 512 字符。</p>
 * @method void setIssuer(string $Issuer) 设置<p>OIDC Issuer(仅oidc)。最大 512 字符。</p>
 * @method string getDiscoveryUrl() 获取<p>OIDC Discovery URL(仅oidc)。最大 1024 字符。</p>
 * @method void setDiscoveryUrl(string $DiscoveryUrl) 设置<p>OIDC Discovery URL(仅oidc)。最大 1024 字符。</p>
 * @method boolean getSkipNonceCheck() 获取<p>跳过nonce校验(仅oidc)</p>
 * @method void setSkipNonceCheck(boolean $SkipNonceCheck) 设置<p>跳过nonce校验(仅oidc)</p>
 * @method string getAuthorizationUrl() 获取<p>授权端点(仅oauth2)。最大 1024 字符。</p>
 * @method void setAuthorizationUrl(string $AuthorizationUrl) 设置<p>授权端点(仅oauth2)。最大 1024 字符。</p>
 * @method string getTokenUrl() 获取<p>Token端点(仅oauth2)</p>
 * @method void setTokenUrl(string $TokenUrl) 设置<p>Token端点(仅oauth2)</p>
 * @method string getUserInfoUrl() 获取<p>查询用户信息端点</p>
 * @method void setUserInfoUrl(string $UserInfoUrl) 设置<p>查询用户信息端点</p>
 * @method string getJwksUri() 获取<p>JWKS URI(仅oauth2)。最大 1024 字符。</p>
 * @method void setJwksUri(string $JwksUri) 设置<p>JWKS URI(仅oauth2)。最大 1024 字符。</p>
 * @method string getMetadataXml() 获取<p>IdP 在内网/无发布地址，管理员从 IdP 控制台导出 XML 粘贴</p>
 * @method void setMetadataXml(string $MetadataXml) 设置<p>IdP 在内网/无发布地址，管理员从 IdP 控制台导出 XML 粘贴</p>
 * @method string getMetadataUrl() 获取<p>IdP 有公网可达的元数据发布地址（Okta、Entra ID、Keycloak 都有），证书轮换时无需人工更新</p>
 * @method void setMetadataUrl(string $MetadataUrl) 设置<p>IdP 有公网可达的元数据发布地址（Okta、Entra ID、Keycloak 都有），证书轮换时无需人工更新</p>
 * @method string getNameIdFormat() 获取<p>控制 SP 发起认证请求时 AuthnRequest.NameIDPolicy.Format 的值，即「要求 IdP 用什么形式标识用户」。影响登录后拿到的用户 ID 形态。</p><p>枚举值：</p><ul><li>不传： 用户ID以SP 元数据声明 persistent，大多数 IdP，可以获取到稳定不透明 ID（如 UUID）。</li><li>urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress： 用户 ID 即邮箱（会转小写，同时回填 email），IdP 用邮箱做主体，或你希望 SAML 用户与邮箱账户打通。</li><li>urn:oasis:names:tc:SAML:2.0:nameid-format:persistent： 显式要求持久 ID，某些 IdP 要求显式声明。</li><li>urn:oasis:names:tc:SAML:2.0:nameid-format:transient： 每次断言都变的临时 ID，基本别用：无法识别同一用户（代码注释明确说它不能用于标识用户）。</li><li>urn:oasis:names:tc:SAML:1.1:nameid-format:unspecified： SP不指定，由 IdP 决定，IdP 不接受任何 format 要求时的兜底。</li></ul>
 * @method void setNameIdFormat(string $NameIdFormat) 设置<p>控制 SP 发起认证请求时 AuthnRequest.NameIDPolicy.Format 的值，即「要求 IdP 用什么形式标识用户」。影响登录后拿到的用户 ID 形态。</p><p>枚举值：</p><ul><li>不传： 用户ID以SP 元数据声明 persistent，大多数 IdP，可以获取到稳定不透明 ID（如 UUID）。</li><li>urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress： 用户 ID 即邮箱（会转小写，同时回填 email），IdP 用邮箱做主体，或你希望 SAML 用户与邮箱账户打通。</li><li>urn:oasis:names:tc:SAML:2.0:nameid-format:persistent： 显式要求持久 ID，某些 IdP 要求显式声明。</li><li>urn:oasis:names:tc:SAML:2.0:nameid-format:transient： 每次断言都变的临时 ID，基本别用：无法识别同一用户（代码注释明确说它不能用于标识用户）。</li><li>urn:oasis:names:tc:SAML:1.1:nameid-format:unspecified： SP不指定，由 IdP 决定，IdP 不接受任何 format 要求时的兜底。</li></ul>
 * @method string getProviderType() 获取<p>身份源类型，创建后不可改。最大 256 字符。</p><p>枚举值：</p><ul><li>oauth2： oauth2类型</li><li>oidc： oidc类型</li><li>saml： saml类型</li><li>cas： cas类型</li></ul>
 * @method void setProviderType(string $ProviderType) 设置<p>身份源类型，创建后不可改。最大 256 字符。</p><p>枚举值：</p><ul><li>oauth2： oauth2类型</li><li>oidc： oidc类型</li><li>saml： saml类型</li><li>cas： cas类型</li></ul>
 * @method string getNameAttribute() 获取<p>可选，CAS 专属，ProviderType=cas 时生效。CAS IdP serviceValidate 响应中用户名属性的取值键，即从认证成功报文里提取用户唯一标识的字段名。未配置时数据面按 “user”取值。支持点路径下钻嵌套结构，如 attributes.uid</p><p>默认值：user</p>
 * @method void setNameAttribute(string $NameAttribute) 设置<p>可选，CAS 专属，ProviderType=cas 时生效。CAS IdP serviceValidate 响应中用户名属性的取值键，即从认证成功报文里提取用户唯一标识的字段名。未配置时数据面按 “user”取值。支持点路径下钻嵌套结构，如 attributes.uid</p><p>默认值：user</p>
 */
class ModifyCustomAuthProviderRequest extends AbstractModel
{
    /**
     * @var string <p>环境id</p>
     */
    public $EnvId;

    /**
     * @var string <p>Provider标识，oautha2或者oidc类型必须以custom:开头。最大 128 字符。SAML 创建时建议始终传 Identifier，如果不传，删除SAML类型只能拿 Id（UUID）去删，如果SAMLIdentifier这样响应有、回传可删，形成闭环。</p>
     */
    public $Identifier;

    /**
     * @var string <p>展示名。最大 128 字符。</p>
     */
    public $Name;

    /**
     * @var string <p>OAuth client id</p>
     */
    public $ClientId;

    /**
     * @var string <p>OAuth client secret(明文；响应中永不出现)。最大 512 字符。</p>
     */
    public $ClientSecret;

    /**
     * @var array <p>OIDC多audience。最多支持 100 个。</p>
     */
    public $AcceptableClientIds;

    /**
     * @var array <p>请求scope</p>
     */
    public $Scopes;

    /**
     * @var boolean <p>PKCEEnabled</p>
     */
    public $PKCEEnabled;

    /**
     * @var string <p>用户属性映射规则。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;email&quot;:&quot;$.email&quot;}</p>
     */
    public $AttributeMapping;

    /**
     * @var array <p>把指定 claim 透传进 JWT 的 custom_claims，供 RLS 策略使用</p>
     */
    public $CustomClaimsAllowList;

    /**
     * @var string <p>额外授权查询参数。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;prompt&quot;:&quot;consent&quot;}</p>
     */
    public $AuthorizationParams;

    /**
     * @var boolean <p>启停开关</p>
     */
    public $Enabled;

    /**
     * @var boolean <p>允许不返回email</p>
     */
    public $EmailOptional;

    /**
     * @var string <p>OIDC Issuer(仅oidc)。最大 512 字符。</p>
     */
    public $Issuer;

    /**
     * @var string <p>OIDC Discovery URL(仅oidc)。最大 1024 字符。</p>
     */
    public $DiscoveryUrl;

    /**
     * @var boolean <p>跳过nonce校验(仅oidc)</p>
     */
    public $SkipNonceCheck;

    /**
     * @var string <p>授权端点(仅oauth2)。最大 1024 字符。</p>
     */
    public $AuthorizationUrl;

    /**
     * @var string <p>Token端点(仅oauth2)</p>
     */
    public $TokenUrl;

    /**
     * @var string <p>查询用户信息端点</p>
     */
    public $UserInfoUrl;

    /**
     * @var string <p>JWKS URI(仅oauth2)。最大 1024 字符。</p>
     */
    public $JwksUri;

    /**
     * @var string <p>IdP 在内网/无发布地址，管理员从 IdP 控制台导出 XML 粘贴</p>
     */
    public $MetadataXml;

    /**
     * @var string <p>IdP 有公网可达的元数据发布地址（Okta、Entra ID、Keycloak 都有），证书轮换时无需人工更新</p>
     */
    public $MetadataUrl;

    /**
     * @var string <p>控制 SP 发起认证请求时 AuthnRequest.NameIDPolicy.Format 的值，即「要求 IdP 用什么形式标识用户」。影响登录后拿到的用户 ID 形态。</p><p>枚举值：</p><ul><li>不传： 用户ID以SP 元数据声明 persistent，大多数 IdP，可以获取到稳定不透明 ID（如 UUID）。</li><li>urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress： 用户 ID 即邮箱（会转小写，同时回填 email），IdP 用邮箱做主体，或你希望 SAML 用户与邮箱账户打通。</li><li>urn:oasis:names:tc:SAML:2.0:nameid-format:persistent： 显式要求持久 ID，某些 IdP 要求显式声明。</li><li>urn:oasis:names:tc:SAML:2.0:nameid-format:transient： 每次断言都变的临时 ID，基本别用：无法识别同一用户（代码注释明确说它不能用于标识用户）。</li><li>urn:oasis:names:tc:SAML:1.1:nameid-format:unspecified： SP不指定，由 IdP 决定，IdP 不接受任何 format 要求时的兜底。</li></ul>
     */
    public $NameIdFormat;

    /**
     * @var string <p>身份源类型，创建后不可改。最大 256 字符。</p><p>枚举值：</p><ul><li>oauth2： oauth2类型</li><li>oidc： oidc类型</li><li>saml： saml类型</li><li>cas： cas类型</li></ul>
     */
    public $ProviderType;

    /**
     * @var string <p>可选，CAS 专属，ProviderType=cas 时生效。CAS IdP serviceValidate 响应中用户名属性的取值键，即从认证成功报文里提取用户唯一标识的字段名。未配置时数据面按 “user”取值。支持点路径下钻嵌套结构，如 attributes.uid</p><p>默认值：user</p>
     */
    public $NameAttribute;

    /**
     * @param string $EnvId <p>环境id</p>
     * @param string $Identifier <p>Provider标识，oautha2或者oidc类型必须以custom:开头。最大 128 字符。SAML 创建时建议始终传 Identifier，如果不传，删除SAML类型只能拿 Id（UUID）去删，如果SAMLIdentifier这样响应有、回传可删，形成闭环。</p>
     * @param string $Name <p>展示名。最大 128 字符。</p>
     * @param string $ClientId <p>OAuth client id</p>
     * @param string $ClientSecret <p>OAuth client secret(明文；响应中永不出现)。最大 512 字符。</p>
     * @param array $AcceptableClientIds <p>OIDC多audience。最多支持 100 个。</p>
     * @param array $Scopes <p>请求scope</p>
     * @param boolean $PKCEEnabled <p>PKCEEnabled</p>
     * @param string $AttributeMapping <p>用户属性映射规则。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;email&quot;:&quot;$.email&quot;}</p>
     * @param array $CustomClaimsAllowList <p>把指定 claim 透传进 JWT 的 custom_claims，供 RLS 策略使用</p>
     * @param string $AuthorizationParams <p>额外授权查询参数。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;prompt&quot;:&quot;consent&quot;}</p>
     * @param boolean $Enabled <p>启停开关</p>
     * @param boolean $EmailOptional <p>允许不返回email</p>
     * @param string $Issuer <p>OIDC Issuer(仅oidc)。最大 512 字符。</p>
     * @param string $DiscoveryUrl <p>OIDC Discovery URL(仅oidc)。最大 1024 字符。</p>
     * @param boolean $SkipNonceCheck <p>跳过nonce校验(仅oidc)</p>
     * @param string $AuthorizationUrl <p>授权端点(仅oauth2)。最大 1024 字符。</p>
     * @param string $TokenUrl <p>Token端点(仅oauth2)</p>
     * @param string $UserInfoUrl <p>查询用户信息端点</p>
     * @param string $JwksUri <p>JWKS URI(仅oauth2)。最大 1024 字符。</p>
     * @param string $MetadataXml <p>IdP 在内网/无发布地址，管理员从 IdP 控制台导出 XML 粘贴</p>
     * @param string $MetadataUrl <p>IdP 有公网可达的元数据发布地址（Okta、Entra ID、Keycloak 都有），证书轮换时无需人工更新</p>
     * @param string $NameIdFormat <p>控制 SP 发起认证请求时 AuthnRequest.NameIDPolicy.Format 的值，即「要求 IdP 用什么形式标识用户」。影响登录后拿到的用户 ID 形态。</p><p>枚举值：</p><ul><li>不传： 用户ID以SP 元数据声明 persistent，大多数 IdP，可以获取到稳定不透明 ID（如 UUID）。</li><li>urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress： 用户 ID 即邮箱（会转小写，同时回填 email），IdP 用邮箱做主体，或你希望 SAML 用户与邮箱账户打通。</li><li>urn:oasis:names:tc:SAML:2.0:nameid-format:persistent： 显式要求持久 ID，某些 IdP 要求显式声明。</li><li>urn:oasis:names:tc:SAML:2.0:nameid-format:transient： 每次断言都变的临时 ID，基本别用：无法识别同一用户（代码注释明确说它不能用于标识用户）。</li><li>urn:oasis:names:tc:SAML:1.1:nameid-format:unspecified： SP不指定，由 IdP 决定，IdP 不接受任何 format 要求时的兜底。</li></ul>
     * @param string $ProviderType <p>身份源类型，创建后不可改。最大 256 字符。</p><p>枚举值：</p><ul><li>oauth2： oauth2类型</li><li>oidc： oidc类型</li><li>saml： saml类型</li><li>cas： cas类型</li></ul>
     * @param string $NameAttribute <p>可选，CAS 专属，ProviderType=cas 时生效。CAS IdP serviceValidate 响应中用户名属性的取值键，即从认证成功报文里提取用户唯一标识的字段名。未配置时数据面按 “user”取值。支持点路径下钻嵌套结构，如 attributes.uid</p><p>默认值：user</p>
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
        if (array_key_exists("EnvId",$param) and $param["EnvId"] !== null) {
            $this->EnvId = $param["EnvId"];
        }

        if (array_key_exists("Identifier",$param) and $param["Identifier"] !== null) {
            $this->Identifier = $param["Identifier"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("ClientId",$param) and $param["ClientId"] !== null) {
            $this->ClientId = $param["ClientId"];
        }

        if (array_key_exists("ClientSecret",$param) and $param["ClientSecret"] !== null) {
            $this->ClientSecret = $param["ClientSecret"];
        }

        if (array_key_exists("AcceptableClientIds",$param) and $param["AcceptableClientIds"] !== null) {
            $this->AcceptableClientIds = $param["AcceptableClientIds"];
        }

        if (array_key_exists("Scopes",$param) and $param["Scopes"] !== null) {
            $this->Scopes = $param["Scopes"];
        }

        if (array_key_exists("PKCEEnabled",$param) and $param["PKCEEnabled"] !== null) {
            $this->PKCEEnabled = $param["PKCEEnabled"];
        }

        if (array_key_exists("AttributeMapping",$param) and $param["AttributeMapping"] !== null) {
            $this->AttributeMapping = $param["AttributeMapping"];
        }

        if (array_key_exists("CustomClaimsAllowList",$param) and $param["CustomClaimsAllowList"] !== null) {
            $this->CustomClaimsAllowList = $param["CustomClaimsAllowList"];
        }

        if (array_key_exists("AuthorizationParams",$param) and $param["AuthorizationParams"] !== null) {
            $this->AuthorizationParams = $param["AuthorizationParams"];
        }

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("EmailOptional",$param) and $param["EmailOptional"] !== null) {
            $this->EmailOptional = $param["EmailOptional"];
        }

        if (array_key_exists("Issuer",$param) and $param["Issuer"] !== null) {
            $this->Issuer = $param["Issuer"];
        }

        if (array_key_exists("DiscoveryUrl",$param) and $param["DiscoveryUrl"] !== null) {
            $this->DiscoveryUrl = $param["DiscoveryUrl"];
        }

        if (array_key_exists("SkipNonceCheck",$param) and $param["SkipNonceCheck"] !== null) {
            $this->SkipNonceCheck = $param["SkipNonceCheck"];
        }

        if (array_key_exists("AuthorizationUrl",$param) and $param["AuthorizationUrl"] !== null) {
            $this->AuthorizationUrl = $param["AuthorizationUrl"];
        }

        if (array_key_exists("TokenUrl",$param) and $param["TokenUrl"] !== null) {
            $this->TokenUrl = $param["TokenUrl"];
        }

        if (array_key_exists("UserInfoUrl",$param) and $param["UserInfoUrl"] !== null) {
            $this->UserInfoUrl = $param["UserInfoUrl"];
        }

        if (array_key_exists("JwksUri",$param) and $param["JwksUri"] !== null) {
            $this->JwksUri = $param["JwksUri"];
        }

        if (array_key_exists("MetadataXml",$param) and $param["MetadataXml"] !== null) {
            $this->MetadataXml = $param["MetadataXml"];
        }

        if (array_key_exists("MetadataUrl",$param) and $param["MetadataUrl"] !== null) {
            $this->MetadataUrl = $param["MetadataUrl"];
        }

        if (array_key_exists("NameIdFormat",$param) and $param["NameIdFormat"] !== null) {
            $this->NameIdFormat = $param["NameIdFormat"];
        }

        if (array_key_exists("ProviderType",$param) and $param["ProviderType"] !== null) {
            $this->ProviderType = $param["ProviderType"];
        }

        if (array_key_exists("NameAttribute",$param) and $param["NameAttribute"] !== null) {
            $this->NameAttribute = $param["NameAttribute"];
        }
    }
}
