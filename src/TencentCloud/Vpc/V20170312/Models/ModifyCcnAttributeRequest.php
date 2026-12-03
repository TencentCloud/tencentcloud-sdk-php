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
namespace TencentCloud\Vpc\V20170312\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyCcnAttribute请求参数结构体
 *
 * @method string getCcnId() 获取<p>CCN实例ID。形如：ccn-f49l6u0z。</p>
 * @method void setCcnId(string $CcnId) 设置<p>CCN实例ID。形如：ccn-f49l6u0z。</p>
 * @method string getCcnName() 获取<p>CCN名称，最大长度不能超过60个字节，限制：CcnName和CcnDescription必须至少选择一个参数输入，否则报错。</p>
 * @method void setCcnName(string $CcnName) 设置<p>CCN名称，最大长度不能超过60个字节，限制：CcnName和CcnDescription必须至少选择一个参数输入，否则报错。</p>
 * @method string getCcnDescription() 获取<p>CCN描述信息，最大长度不能超过100个字节，限制：CcnName和CcnDescription必须至少选择一个参数输入，否则报错。</p>
 * @method void setCcnDescription(string $CcnDescription) 设置<p>CCN描述信息，最大长度不能超过100个字节，限制：CcnName和CcnDescription必须至少选择一个参数输入，否则报错。</p>
 * @method boolean getRouteECMPFlag() 获取<p>是否开启等价路由功能。<code>False</code> 不开启，<code>True</code> 开启。</p>
 * @method void setRouteECMPFlag(boolean $RouteECMPFlag) 设置<p>是否开启等价路由功能。<code>False</code> 不开启，<code>True</code> 开启。</p>
 * @method boolean getRouteOverlapFlag() 获取<p>是否开启路由重叠功能。<code>False</code> 不开启，<code>True</code> 开启。</p>
 * @method void setRouteOverlapFlag(boolean $RouteOverlapFlag) 设置<p>是否开启路由重叠功能。<code>False</code> 不开启，<code>True</code> 开启。</p>
 * @method boolean getTrafficMarkingPolicyFlag() 获取<p>是否开启qos功能。<code>False</code> 不开启，<code>True</code> 开启。</p>
 * @method void setTrafficMarkingPolicyFlag(boolean $TrafficMarkingPolicyFlag) 设置<p>是否开启qos功能。<code>False</code> 不开启，<code>True</code> 开启。</p>
 * @method boolean getMixedBillingFlag() 获取<p>是否切换为混合计费</p>
 * @method void setMixedBillingFlag(boolean $MixedBillingFlag) 设置<p>是否切换为混合计费</p>
 */
class ModifyCcnAttributeRequest extends AbstractModel
{
    /**
     * @var string <p>CCN实例ID。形如：ccn-f49l6u0z。</p>
     */
    public $CcnId;

    /**
     * @var string <p>CCN名称，最大长度不能超过60个字节，限制：CcnName和CcnDescription必须至少选择一个参数输入，否则报错。</p>
     */
    public $CcnName;

    /**
     * @var string <p>CCN描述信息，最大长度不能超过100个字节，限制：CcnName和CcnDescription必须至少选择一个参数输入，否则报错。</p>
     */
    public $CcnDescription;

    /**
     * @var boolean <p>是否开启等价路由功能。<code>False</code> 不开启，<code>True</code> 开启。</p>
     */
    public $RouteECMPFlag;

    /**
     * @var boolean <p>是否开启路由重叠功能。<code>False</code> 不开启，<code>True</code> 开启。</p>
     */
    public $RouteOverlapFlag;

    /**
     * @var boolean <p>是否开启qos功能。<code>False</code> 不开启，<code>True</code> 开启。</p>
     */
    public $TrafficMarkingPolicyFlag;

    /**
     * @var boolean <p>是否切换为混合计费</p>
     */
    public $MixedBillingFlag;

    /**
     * @param string $CcnId <p>CCN实例ID。形如：ccn-f49l6u0z。</p>
     * @param string $CcnName <p>CCN名称，最大长度不能超过60个字节，限制：CcnName和CcnDescription必须至少选择一个参数输入，否则报错。</p>
     * @param string $CcnDescription <p>CCN描述信息，最大长度不能超过100个字节，限制：CcnName和CcnDescription必须至少选择一个参数输入，否则报错。</p>
     * @param boolean $RouteECMPFlag <p>是否开启等价路由功能。<code>False</code> 不开启，<code>True</code> 开启。</p>
     * @param boolean $RouteOverlapFlag <p>是否开启路由重叠功能。<code>False</code> 不开启，<code>True</code> 开启。</p>
     * @param boolean $TrafficMarkingPolicyFlag <p>是否开启qos功能。<code>False</code> 不开启，<code>True</code> 开启。</p>
     * @param boolean $MixedBillingFlag <p>是否切换为混合计费</p>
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
        if (array_key_exists("CcnId",$param) and $param["CcnId"] !== null) {
            $this->CcnId = $param["CcnId"];
        }

        if (array_key_exists("CcnName",$param) and $param["CcnName"] !== null) {
            $this->CcnName = $param["CcnName"];
        }

        if (array_key_exists("CcnDescription",$param) and $param["CcnDescription"] !== null) {
            $this->CcnDescription = $param["CcnDescription"];
        }

        if (array_key_exists("RouteECMPFlag",$param) and $param["RouteECMPFlag"] !== null) {
            $this->RouteECMPFlag = $param["RouteECMPFlag"];
        }

        if (array_key_exists("RouteOverlapFlag",$param) and $param["RouteOverlapFlag"] !== null) {
            $this->RouteOverlapFlag = $param["RouteOverlapFlag"];
        }

        if (array_key_exists("TrafficMarkingPolicyFlag",$param) and $param["TrafficMarkingPolicyFlag"] !== null) {
            $this->TrafficMarkingPolicyFlag = $param["TrafficMarkingPolicyFlag"];
        }

        if (array_key_exists("MixedBillingFlag",$param) and $param["MixedBillingFlag"] !== null) {
            $this->MixedBillingFlag = $param["MixedBillingFlag"];
        }
    }
}
