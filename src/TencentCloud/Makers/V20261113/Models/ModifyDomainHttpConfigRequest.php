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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyDomainHttpConfig请求参数结构体
 *
 * @method string getZoneId() 获取<p>Makers 站点 ID</p>
 * @method void setZoneId(string $ZoneId) 设置<p>Makers 站点 ID</p>
 * @method string getDomain() 获取<p>要修改 HTTP 配置的域名</p>
 * @method void setDomain(string $Domain) 设置<p>要修改 HTTP 配置的域名</p>
 * @method SwitchConfig getIpv6() 获取<p>IPv6 开关</p>
 * @method void setIpv6(SwitchConfig $Ipv6) 设置<p>IPv6 开关</p>
 * @method SwitchConfig getHttp2() 获取<p>HTTP/2 开关</p>
 * @method void setHttp2(SwitchConfig $Http2) 设置<p>HTTP/2 开关</p>
 * @method SwitchConfig getOcspStapling() 获取<p>OCSP 装订开关</p>
 * @method void setOcspStapling(SwitchConfig $OcspStapling) 设置<p>OCSP 装订开关</p>
 * @method ForceRedirectConfig getForceRedirect() 获取<p>强制 HTTPS 跳转</p>
 * @method void setForceRedirect(ForceRedirectConfig $ForceRedirect) 设置<p>强制 HTTPS 跳转</p>
 * @method HstsConfig getHsts() 获取<p>HSTS 配置</p>
 * @method void setHsts(HstsConfig $Hsts) 设置<p>HSTS 配置</p>
 */
class ModifyDomainHttpConfigRequest extends AbstractModel
{
    /**
     * @var string <p>Makers 站点 ID</p>
     */
    public $ZoneId;

    /**
     * @var string <p>要修改 HTTP 配置的域名</p>
     */
    public $Domain;

    /**
     * @var SwitchConfig <p>IPv6 开关</p>
     */
    public $Ipv6;

    /**
     * @var SwitchConfig <p>HTTP/2 开关</p>
     */
    public $Http2;

    /**
     * @var SwitchConfig <p>OCSP 装订开关</p>
     */
    public $OcspStapling;

    /**
     * @var ForceRedirectConfig <p>强制 HTTPS 跳转</p>
     */
    public $ForceRedirect;

    /**
     * @var HstsConfig <p>HSTS 配置</p>
     */
    public $Hsts;

    /**
     * @param string $ZoneId <p>Makers 站点 ID</p>
     * @param string $Domain <p>要修改 HTTP 配置的域名</p>
     * @param SwitchConfig $Ipv6 <p>IPv6 开关</p>
     * @param SwitchConfig $Http2 <p>HTTP/2 开关</p>
     * @param SwitchConfig $OcspStapling <p>OCSP 装订开关</p>
     * @param ForceRedirectConfig $ForceRedirect <p>强制 HTTPS 跳转</p>
     * @param HstsConfig $Hsts <p>HSTS 配置</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("Domain",$param) and $param["Domain"] !== null) {
            $this->Domain = $param["Domain"];
        }

        if (array_key_exists("Ipv6",$param) and $param["Ipv6"] !== null) {
            $this->Ipv6 = new SwitchConfig();
            $this->Ipv6->deserialize($param["Ipv6"]);
        }

        if (array_key_exists("Http2",$param) and $param["Http2"] !== null) {
            $this->Http2 = new SwitchConfig();
            $this->Http2->deserialize($param["Http2"]);
        }

        if (array_key_exists("OcspStapling",$param) and $param["OcspStapling"] !== null) {
            $this->OcspStapling = new SwitchConfig();
            $this->OcspStapling->deserialize($param["OcspStapling"]);
        }

        if (array_key_exists("ForceRedirect",$param) and $param["ForceRedirect"] !== null) {
            $this->ForceRedirect = new ForceRedirectConfig();
            $this->ForceRedirect->deserialize($param["ForceRedirect"]);
        }

        if (array_key_exists("Hsts",$param) and $param["Hsts"] !== null) {
            $this->Hsts = new HstsConfig();
            $this->Hsts->deserialize($param["Hsts"]);
        }
    }
}
