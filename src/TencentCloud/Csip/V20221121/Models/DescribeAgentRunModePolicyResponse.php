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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeAgentRunModePolicy返回参数结构体
 *
 * @method CsipRunModeCustomPolicyInfo getCustomPolicy() 获取<p>有效自定义运行参数</p>
 * @method void setCustomPolicy(CsipRunModeCustomPolicyInfo $CustomPolicy) 设置<p>有效自定义运行参数</p>
 * @method array getAdvanceMachines() 获取<p>安全优先机器列表</p>
 * @method void setAdvanceMachines(array $AdvanceMachines) 设置<p>安全优先机器列表</p>
 * @method integer getAdvanceTotalCount() 获取<p>搜索后安全优先机器总数</p>
 * @method void setAdvanceTotalCount(integer $AdvanceTotalCount) 设置<p>搜索后安全优先机器总数</p>
 * @method array getCustomMachines() 获取<p>自定义机器列表</p>
 * @method void setCustomMachines(array $CustomMachines) 设置<p>自定义机器列表</p>
 * @method integer getCustomTotalCount() 获取<p>搜索后自定义机器总数</p>
 * @method void setCustomTotalCount(integer $CustomTotalCount) 设置<p>搜索后自定义机器总数</p>
 * @method array getBasicMachines() 获取<p>业务优先模式主机，排除启用的安全优先和自定义绑定</p>
 * @method void setBasicMachines(array $BasicMachines) 设置<p>业务优先模式主机，排除启用的安全优先和自定义绑定</p>
 * @method integer getBasicTotalCount() 获取<p>过滤后的业务优先主机总数</p>
 * @method void setBasicTotalCount(integer $BasicTotalCount) 设置<p>过滤后的业务优先主机总数</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeAgentRunModePolicyResponse extends AbstractModel
{
    /**
     * @var CsipRunModeCustomPolicyInfo <p>有效自定义运行参数</p>
     */
    public $CustomPolicy;

    /**
     * @var array <p>安全优先机器列表</p>
     */
    public $AdvanceMachines;

    /**
     * @var integer <p>搜索后安全优先机器总数</p>
     */
    public $AdvanceTotalCount;

    /**
     * @var array <p>自定义机器列表</p>
     */
    public $CustomMachines;

    /**
     * @var integer <p>搜索后自定义机器总数</p>
     */
    public $CustomTotalCount;

    /**
     * @var array <p>业务优先模式主机，排除启用的安全优先和自定义绑定</p>
     */
    public $BasicMachines;

    /**
     * @var integer <p>过滤后的业务优先主机总数</p>
     */
    public $BasicTotalCount;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param CsipRunModeCustomPolicyInfo $CustomPolicy <p>有效自定义运行参数</p>
     * @param array $AdvanceMachines <p>安全优先机器列表</p>
     * @param integer $AdvanceTotalCount <p>搜索后安全优先机器总数</p>
     * @param array $CustomMachines <p>自定义机器列表</p>
     * @param integer $CustomTotalCount <p>搜索后自定义机器总数</p>
     * @param array $BasicMachines <p>业务优先模式主机，排除启用的安全优先和自定义绑定</p>
     * @param integer $BasicTotalCount <p>过滤后的业务优先主机总数</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("CustomPolicy",$param) and $param["CustomPolicy"] !== null) {
            $this->CustomPolicy = new CsipRunModeCustomPolicyInfo();
            $this->CustomPolicy->deserialize($param["CustomPolicy"]);
        }

        if (array_key_exists("AdvanceMachines",$param) and $param["AdvanceMachines"] !== null) {
            $this->AdvanceMachines = [];
            foreach ($param["AdvanceMachines"] as $key => $value){
                $obj = new CsipRunModePolicyMachine();
                $obj->deserialize($value);
                array_push($this->AdvanceMachines, $obj);
            }
        }

        if (array_key_exists("AdvanceTotalCount",$param) and $param["AdvanceTotalCount"] !== null) {
            $this->AdvanceTotalCount = $param["AdvanceTotalCount"];
        }

        if (array_key_exists("CustomMachines",$param) and $param["CustomMachines"] !== null) {
            $this->CustomMachines = [];
            foreach ($param["CustomMachines"] as $key => $value){
                $obj = new CsipRunModePolicyMachine();
                $obj->deserialize($value);
                array_push($this->CustomMachines, $obj);
            }
        }

        if (array_key_exists("CustomTotalCount",$param) and $param["CustomTotalCount"] !== null) {
            $this->CustomTotalCount = $param["CustomTotalCount"];
        }

        if (array_key_exists("BasicMachines",$param) and $param["BasicMachines"] !== null) {
            $this->BasicMachines = [];
            foreach ($param["BasicMachines"] as $key => $value){
                $obj = new CsipRunModePolicyMachine();
                $obj->deserialize($value);
                array_push($this->BasicMachines, $obj);
            }
        }

        if (array_key_exists("BasicTotalCount",$param) and $param["BasicTotalCount"] !== null) {
            $this->BasicTotalCount = $param["BasicTotalCount"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
