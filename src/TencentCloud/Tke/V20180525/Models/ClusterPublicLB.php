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
namespace TencentCloud\Tke\V20180525\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 弹性容器集群公网访问负载均衡信息
 *
 * @method boolean getEnabled() 获取<p>是否开启公网访问LB</p>
 * @method void setEnabled(boolean $Enabled) 设置<p>是否开启公网访问LB</p>
 * @method array getAllowFromCidrs() 获取<p>允许访问的来源CIDR列表</p>
 * @method void setAllowFromCidrs(array $AllowFromCidrs) 设置<p>允许访问的来源CIDR列表</p>
 * @method string getExtraParam() 获取<p>外网访问相关的扩展参数，格式为json</p>
 * @method void setExtraParam(string $ExtraParam) 设置<p>外网访问相关的扩展参数，格式为json</p>
 * @method string getSecurityGroup() 获取<p>新内外网功能，需要传递安全组</p>
 * @method void setSecurityGroup(string $SecurityGroup) 设置<p>新内外网功能，需要传递安全组</p>
 * @method array getSecurityPolicies() 获取<p>安全策略放通单个IP或CIDR(例如: &quot;192.168.1.0/24&quot;,默认为拒绝所有)</p>
 * @method void setSecurityPolicies(array $SecurityPolicies) 设置<p>安全策略放通单个IP或CIDR(例如: &quot;192.168.1.0/24&quot;,默认为拒绝所有)</p>
 */
class ClusterPublicLB extends AbstractModel
{
    /**
     * @var boolean <p>是否开启公网访问LB</p>
     */
    public $Enabled;

    /**
     * @var array <p>允许访问的来源CIDR列表</p>
     */
    public $AllowFromCidrs;

    /**
     * @var string <p>外网访问相关的扩展参数，格式为json</p>
     */
    public $ExtraParam;

    /**
     * @var string <p>新内外网功能，需要传递安全组</p>
     */
    public $SecurityGroup;

    /**
     * @var array <p>安全策略放通单个IP或CIDR(例如: &quot;192.168.1.0/24&quot;,默认为拒绝所有)</p>
     */
    public $SecurityPolicies;

    /**
     * @param boolean $Enabled <p>是否开启公网访问LB</p>
     * @param array $AllowFromCidrs <p>允许访问的来源CIDR列表</p>
     * @param string $ExtraParam <p>外网访问相关的扩展参数，格式为json</p>
     * @param string $SecurityGroup <p>新内外网功能，需要传递安全组</p>
     * @param array $SecurityPolicies <p>安全策略放通单个IP或CIDR(例如: &quot;192.168.1.0/24&quot;,默认为拒绝所有)</p>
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
        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("AllowFromCidrs",$param) and $param["AllowFromCidrs"] !== null) {
            $this->AllowFromCidrs = $param["AllowFromCidrs"];
        }

        if (array_key_exists("ExtraParam",$param) and $param["ExtraParam"] !== null) {
            $this->ExtraParam = $param["ExtraParam"];
        }

        if (array_key_exists("SecurityGroup",$param) and $param["SecurityGroup"] !== null) {
            $this->SecurityGroup = $param["SecurityGroup"];
        }

        if (array_key_exists("SecurityPolicies",$param) and $param["SecurityPolicies"] !== null) {
            $this->SecurityPolicies = $param["SecurityPolicies"];
        }
    }
}
