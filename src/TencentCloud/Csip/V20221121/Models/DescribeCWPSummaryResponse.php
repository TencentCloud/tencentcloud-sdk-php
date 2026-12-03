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
 * DescribeCWPSummary返回参数结构体
 *
 * @method integer getExposedMachineCount() 获取<p>暴露机器数量</p>
 * @method void setExposedMachineCount(integer $ExposedMachineCount) 设置<p>暴露机器数量</p>
 * @method integer getUninstalledAgentCount() 获取<p>未安装主机安全Agent的机器数量</p>
 * @method void setUninstalledAgentCount(integer $UninstalledAgentCount) 设置<p>未安装主机安全Agent的机器数量</p>
 * @method integer getOfflineAgentCount() 获取<p>Agent已离线的机器数量</p>
 * @method void setOfflineAgentCount(integer $OfflineAgentCount) 设置<p>Agent已离线的机器数量</p>
 * @method integer getUnauthorizedAgentCount() 获取<p>基础版的机器数量</p>
 * @method void setUnauthorizedAgentCount(integer $UnauthorizedAgentCount) 设置<p>基础版的机器数量</p>
 * @method integer getNewMachineCount() 获取<p>新机器数量（最近15天）</p>
 * @method void setNewMachineCount(integer $NewMachineCount) 设置<p>新机器数量（最近15天）</p>
 * @method integer getNotProtectedCount() 获取<p>未防护机器数量</p>
 * @method void setNotProtectedCount(integer $NotProtectedCount) 设置<p>未防护机器数量</p>
 * @method array getCloudMachineInfo() 获取<p>多云主机统计</p>
 * @method void setCloudMachineInfo(array $CloudMachineInfo) 设置<p>多云主机统计</p>
 * @method integer getLeftQuota() 获取<p>剩余配额</p>
 * @method void setLeftQuota(integer $LeftQuota) 设置<p>剩余配额</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeCWPSummaryResponse extends AbstractModel
{
    /**
     * @var integer <p>暴露机器数量</p>
     */
    public $ExposedMachineCount;

    /**
     * @var integer <p>未安装主机安全Agent的机器数量</p>
     */
    public $UninstalledAgentCount;

    /**
     * @var integer <p>Agent已离线的机器数量</p>
     */
    public $OfflineAgentCount;

    /**
     * @var integer <p>基础版的机器数量</p>
     */
    public $UnauthorizedAgentCount;

    /**
     * @var integer <p>新机器数量（最近15天）</p>
     */
    public $NewMachineCount;

    /**
     * @var integer <p>未防护机器数量</p>
     */
    public $NotProtectedCount;

    /**
     * @var array <p>多云主机统计</p>
     */
    public $CloudMachineInfo;

    /**
     * @var integer <p>剩余配额</p>
     */
    public $LeftQuota;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $ExposedMachineCount <p>暴露机器数量</p>
     * @param integer $UninstalledAgentCount <p>未安装主机安全Agent的机器数量</p>
     * @param integer $OfflineAgentCount <p>Agent已离线的机器数量</p>
     * @param integer $UnauthorizedAgentCount <p>基础版的机器数量</p>
     * @param integer $NewMachineCount <p>新机器数量（最近15天）</p>
     * @param integer $NotProtectedCount <p>未防护机器数量</p>
     * @param array $CloudMachineInfo <p>多云主机统计</p>
     * @param integer $LeftQuota <p>剩余配额</p>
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
        if (array_key_exists("ExposedMachineCount",$param) and $param["ExposedMachineCount"] !== null) {
            $this->ExposedMachineCount = $param["ExposedMachineCount"];
        }

        if (array_key_exists("UninstalledAgentCount",$param) and $param["UninstalledAgentCount"] !== null) {
            $this->UninstalledAgentCount = $param["UninstalledAgentCount"];
        }

        if (array_key_exists("OfflineAgentCount",$param) and $param["OfflineAgentCount"] !== null) {
            $this->OfflineAgentCount = $param["OfflineAgentCount"];
        }

        if (array_key_exists("UnauthorizedAgentCount",$param) and $param["UnauthorizedAgentCount"] !== null) {
            $this->UnauthorizedAgentCount = $param["UnauthorizedAgentCount"];
        }

        if (array_key_exists("NewMachineCount",$param) and $param["NewMachineCount"] !== null) {
            $this->NewMachineCount = $param["NewMachineCount"];
        }

        if (array_key_exists("NotProtectedCount",$param) and $param["NotProtectedCount"] !== null) {
            $this->NotProtectedCount = $param["NotProtectedCount"];
        }

        if (array_key_exists("CloudMachineInfo",$param) and $param["CloudMachineInfo"] !== null) {
            $this->CloudMachineInfo = [];
            foreach ($param["CloudMachineInfo"] as $key => $value){
                $obj = new CloudMachineInfo();
                $obj->deserialize($value);
                array_push($this->CloudMachineInfo, $obj);
            }
        }

        if (array_key_exists("LeftQuota",$param) and $param["LeftQuota"] !== null) {
            $this->LeftQuota = $param["LeftQuota"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
