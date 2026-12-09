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
 * 自定义OAuth Provider
 *
 * @method string getId() 获取<p>Provider主键(UUID)</p>
 * @method void setId(string $Id) 设置<p>Provider主键(UUID)</p>
 * @method string getIdentifier() 获取<p>Provider标识(以custom:开头)</p>
 * @method void setIdentifier(string $Identifier) 设置<p>Provider标识(以custom:开头)</p>
 * @method string getProviderType() 获取<p>身份源类型，创建后不可改。最大 256 字符。</p><p>枚举值：</p><ul><li>oauth2： oauth2类型</li><li>oidc： oidc类型</li><li>saml： saml类型</li><li>cas： cas类型</li></ul>
 * @method void setProviderType(string $ProviderType) 设置<p>身份源类型，创建后不可改。最大 256 字符。</p><p>枚举值：</p><ul><li>oauth2： oauth2类型</li><li>oidc： oidc类型</li><li>saml： saml类型</li><li>cas： cas类型</li></ul>
 * @method string getName() 获取<p>展示名</p>
 * @method void setName(string $Name) 设置<p>展示名</p>
 * @method string getClientId() 获取<p>OAuth client id</p>
 * @method void setClientId(string $ClientId) 设置<p>OAuth client id</p>
 * @method array getAcceptableClientIds() 获取<p>OIDC多audience。最多支持 100 个。</p>
 * @method void setAcceptableClientIds(array $AcceptableClientIds) 设置<p>OIDC多audience。最多支持 100 个。</p>
 * @method array getScopes() 获取<p>请求scope</p>
 * @method void setScopes(array $Scopes) 设置<p>请求scope</p>
 * @method string getAttributeMapping() 获取<p>用户属性映射规则。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;email&quot;:&quot;$.email&quot;}</p>
 * @method void setAttributeMapping(string $AttributeMapping) 设置<p>用户属性映射规则。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;email&quot;:&quot;$.email&quot;}</p>
 * @method string getAuthorizationParams() 获取<p>额外授权查询参数。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;prompt&quot;:&quot;consent&quot;}</p>
 * @method void setAuthorizationParams(string $AuthorizationParams) 设置<p>额外授权查询参数。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;prompt&quot;:&quot;consent&quot;}</p>
 * @method boolean getEnabled() 获取<p>启停开关</p>
 * @method void setEnabled(boolean $Enabled) 设置<p>启停开关</p>
 * @method boolean getEmailOptional() 获取<p>允许不返回email</p>
 * @method void setEmailOptional(boolean $EmailOptional) 设置<p>允许不返回email</p>
 * @method string getIssuer() 获取<p>OIDC Issuer(仅oidc)</p>
 * @method void setIssuer(string $Issuer) 设置<p>OIDC Issuer(仅oidc)</p>
 * @method string getDiscoveryUrl() 获取<p>OIDC Discovery URL(仅oidc)</p>
 * @method void setDiscoveryUrl(string $DiscoveryUrl) 设置<p>OIDC Discovery URL(仅oidc)</p>
 * @method boolean getSkipNonceCheck() 获取<p>跳过nonce校验(仅oidc)</p>
 * @method void setSkipNonceCheck(boolean $SkipNonceCheck) 设置<p>跳过nonce校验(仅oidc)</p>
 * @method string getAuthorizationUrl() 获取<p>授权端点(仅oauth2)</p>
 * @method void setAuthorizationUrl(string $AuthorizationUrl) 设置<p>授权端点(仅oauth2)</p>
 * @method string getTokenUrl() 获取<p>Token端点(仅oauth2)</p>
 * @method void setTokenUrl(string $TokenUrl) 设置<p>Token端点(仅oauth2)</p>
 * @method string getUserInfoUrl() 获取<p>查询用户端点</p>
 * @method void setUserInfoUrl(string $UserInfoUrl) 设置<p>查询用户端点</p>
 * @method string getJwksUri() 获取<p>JWKS URI(仅oauth2)</p>
 * @method void setJwksUri(string $JwksUri) 设置<p>JWKS URI(仅oauth2)</p>
 * @method string getCreatedAt() 获取<p>创建时间(RFC3339)(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method void setCreatedAt(string $CreatedAt) 设置<p>创建时间(RFC3339)(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method string getUpdatedAt() 获取<p>更新时间(RFC3339)(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method void setUpdatedAt(string $UpdatedAt) 设置<p>更新时间(RFC3339)(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
 * @method CustomSamlProvider getSaml() 获取<p>SAML 协议的专属配置对象，即该身份源对接的 IdP 元数据与断言解析规则。仅当身份源类型为 SAML（ProviderType=saml）时返回；OAuth/OIDC、CAS 身份源的响应中不含该字段</p>
 * @method void setSaml(CustomSamlProvider $Saml) 设置<p>SAML 协议的专属配置对象，即该身份源对接的 IdP 元数据与断言解析规则。仅当身份源类型为 SAML（ProviderType=saml）时返回；OAuth/OIDC、CAS 身份源的响应中不含该字段</p>
 * @method string getNameAttribute() 获取<p>可选，CAS 专属，ProviderType=cas 时生效。<br>CAS IdP serviceValidate 响应中用户名属性的取值键，即从认证成功报文里提取用户唯一标识的字段名。未配置时数据面按 “user”取值。支持点路径下钻嵌套结构，如 attributes.uid</p><p>默认值：user</p>
 * @method void setNameAttribute(string $NameAttribute) 设置<p>可选，CAS 专属，ProviderType=cas 时生效。<br>CAS IdP serviceValidate 响应中用户名属性的取值键，即从认证成功报文里提取用户唯一标识的字段名。未配置时数据面按 “user”取值。支持点路径下钻嵌套结构，如 attributes.uid</p><p>默认值：user</p>
 */
class CustomAuthProvider extends AbstractModel
{
    /**
     * @var string <p>Provider主键(UUID)</p>
     */
    public $Id;

    /**
     * @var string <p>Provider标识(以custom:开头)</p>
     */
    public $Identifier;

    /**
     * @var string <p>身份源类型，创建后不可改。最大 256 字符。</p><p>枚举值：</p><ul><li>oauth2： oauth2类型</li><li>oidc： oidc类型</li><li>saml： saml类型</li><li>cas： cas类型</li></ul>
     */
    public $ProviderType;

    /**
     * @var string <p>展示名</p>
     */
    public $Name;

    /**
     * @var string <p>OAuth client id</p>
     */
    public $ClientId;

    /**
     * @var array <p>OIDC多audience。最多支持 100 个。</p>
     */
    public $AcceptableClientIds;

    /**
     * @var array <p>请求scope</p>
     */
    public $Scopes;

    /**
     * @var string <p>用户属性映射规则。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;email&quot;:&quot;$.email&quot;}</p>
     */
    public $AttributeMapping;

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
     * @var string <p>OIDC Issuer(仅oidc)</p>
     */
    public $Issuer;

    /**
     * @var string <p>OIDC Discovery URL(仅oidc)</p>
     */
    public $DiscoveryUrl;

    /**
     * @var boolean <p>跳过nonce校验(仅oidc)</p>
     */
    public $SkipNonceCheck;

    /**
     * @var string <p>授权端点(仅oauth2)</p>
     */
    public $AuthorizationUrl;

    /**
     * @var string <p>Token端点(仅oauth2)</p>
     */
    public $TokenUrl;

    /**
     * @var string <p>查询用户端点</p>
     */
    public $UserInfoUrl;

    /**
     * @var string <p>JWKS URI(仅oauth2)</p>
     */
    public $JwksUri;

    /**
     * @var string <p>创建时间(RFC3339)(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     */
    public $CreatedAt;

    /**
     * @var string <p>更新时间(RFC3339)(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     */
    public $UpdatedAt;

    /**
     * @var CustomSamlProvider <p>SAML 协议的专属配置对象，即该身份源对接的 IdP 元数据与断言解析规则。仅当身份源类型为 SAML（ProviderType=saml）时返回；OAuth/OIDC、CAS 身份源的响应中不含该字段</p>
     */
    public $Saml;

    /**
     * @var string <p>可选，CAS 专属，ProviderType=cas 时生效。<br>CAS IdP serviceValidate 响应中用户名属性的取值键，即从认证成功报文里提取用户唯一标识的字段名。未配置时数据面按 “user”取值。支持点路径下钻嵌套结构，如 attributes.uid</p><p>默认值：user</p>
     */
    public $NameAttribute;

    /**
     * @param string $Id <p>Provider主键(UUID)</p>
     * @param string $Identifier <p>Provider标识(以custom:开头)</p>
     * @param string $ProviderType <p>身份源类型，创建后不可改。最大 256 字符。</p><p>枚举值：</p><ul><li>oauth2： oauth2类型</li><li>oidc： oidc类型</li><li>saml： saml类型</li><li>cas： cas类型</li></ul>
     * @param string $Name <p>展示名</p>
     * @param string $ClientId <p>OAuth client id</p>
     * @param array $AcceptableClientIds <p>OIDC多audience。最多支持 100 个。</p>
     * @param array $Scopes <p>请求scope</p>
     * @param string $AttributeMapping <p>用户属性映射规则。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;email&quot;:&quot;$.email&quot;}</p>
     * @param string $AuthorizationParams <p>额外授权查询参数。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;prompt&quot;:&quot;consent&quot;}</p>
     * @param boolean $Enabled <p>启停开关</p>
     * @param boolean $EmailOptional <p>允许不返回email</p>
     * @param string $Issuer <p>OIDC Issuer(仅oidc)</p>
     * @param string $DiscoveryUrl <p>OIDC Discovery URL(仅oidc)</p>
     * @param boolean $SkipNonceCheck <p>跳过nonce校验(仅oidc)</p>
     * @param string $AuthorizationUrl <p>授权端点(仅oauth2)</p>
     * @param string $TokenUrl <p>Token端点(仅oauth2)</p>
     * @param string $UserInfoUrl <p>查询用户端点</p>
     * @param string $JwksUri <p>JWKS URI(仅oauth2)</p>
     * @param string $CreatedAt <p>创建时间(RFC3339)(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     * @param string $UpdatedAt <p>更新时间(RFC3339)(RFC3339, UTC+0, 格式 YYYY-MM-DDTHH:mm:ssZ)</p>
     * @param CustomSamlProvider $Saml <p>SAML 协议的专属配置对象，即该身份源对接的 IdP 元数据与断言解析规则。仅当身份源类型为 SAML（ProviderType=saml）时返回；OAuth/OIDC、CAS 身份源的响应中不含该字段</p>
     * @param string $NameAttribute <p>可选，CAS 专属，ProviderType=cas 时生效。<br>CAS IdP serviceValidate 响应中用户名属性的取值键，即从认证成功报文里提取用户唯一标识的字段名。未配置时数据面按 “user”取值。支持点路径下钻嵌套结构，如 attributes.uid</p><p>默认值：user</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Identifier",$param) and $param["Identifier"] !== null) {
            $this->Identifier = $param["Identifier"];
        }

        if (array_key_exists("ProviderType",$param) and $param["ProviderType"] !== null) {
            $this->ProviderType = $param["ProviderType"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("ClientId",$param) and $param["ClientId"] !== null) {
            $this->ClientId = $param["ClientId"];
        }

        if (array_key_exists("AcceptableClientIds",$param) and $param["AcceptableClientIds"] !== null) {
            $this->AcceptableClientIds = $param["AcceptableClientIds"];
        }

        if (array_key_exists("Scopes",$param) and $param["Scopes"] !== null) {
            $this->Scopes = $param["Scopes"];
        }

        if (array_key_exists("AttributeMapping",$param) and $param["AttributeMapping"] !== null) {
            $this->AttributeMapping = $param["AttributeMapping"];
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

        if (array_key_exists("CreatedAt",$param) and $param["CreatedAt"] !== null) {
            $this->CreatedAt = $param["CreatedAt"];
        }

        if (array_key_exists("UpdatedAt",$param) and $param["UpdatedAt"] !== null) {
            $this->UpdatedAt = $param["UpdatedAt"];
        }

        if (array_key_exists("Saml",$param) and $param["Saml"] !== null) {
            $this->Saml = new CustomSamlProvider();
            $this->Saml->deserialize($param["Saml"]);
        }

        if (array_key_exists("NameAttribute",$param) and $param["NameAttribute"] !== null) {
            $this->NameAttribute = $param["NameAttribute"];
        }
    }
}
