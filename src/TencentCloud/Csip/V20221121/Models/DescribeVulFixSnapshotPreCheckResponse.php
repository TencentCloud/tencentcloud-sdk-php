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
 * DescribeVulFixSnapshotPreCheck返回参数结构体
 *
 * @method integer getTotalCount() 获取<p>所选主机总数，按实例ID去重</p>
 * @method void setTotalCount(integer $TotalCount) 设置<p>所选主机总数，按实例ID去重</p>
 * @method integer getLighthouseCount() 获取<p>所选LH主机数量</p>
 * @method void setLighthouseCount(integer $LighthouseCount) 设置<p>所选LH主机数量</p>
 * @method integer getReusableSnapshotCount() 获取<p>命中近期可复用快照的LH主机数量</p>
 * @method void setReusableSnapshotCount(integer $ReusableSnapshotCount) 设置<p>命中近期可复用快照的LH主机数量</p>
 * @method integer getSnapshotUnavailableCount() 获取<p>无法新建或无法确认快照可用性的LH主机数量</p>
 * @method void setSnapshotUnavailableCount(integer $SnapshotUnavailableCount) 设置<p>无法新建或无法确认快照可用性的LH主机数量</p>
 * @method array getData() 获取<p>快照异常主机明细，无异常时返回空数组</p>
 * @method void setData(array $Data) 设置<p>快照异常主机明细，无异常时返回空数组</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeVulFixSnapshotPreCheckResponse extends AbstractModel
{
    /**
     * @var integer <p>所选主机总数，按实例ID去重</p>
     */
    public $TotalCount;

    /**
     * @var integer <p>所选LH主机数量</p>
     */
    public $LighthouseCount;

    /**
     * @var integer <p>命中近期可复用快照的LH主机数量</p>
     */
    public $ReusableSnapshotCount;

    /**
     * @var integer <p>无法新建或无法确认快照可用性的LH主机数量</p>
     */
    public $SnapshotUnavailableCount;

    /**
     * @var array <p>快照异常主机明细，无异常时返回空数组</p>
     */
    public $Data;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $TotalCount <p>所选主机总数，按实例ID去重</p>
     * @param integer $LighthouseCount <p>所选LH主机数量</p>
     * @param integer $ReusableSnapshotCount <p>命中近期可复用快照的LH主机数量</p>
     * @param integer $SnapshotUnavailableCount <p>无法新建或无法确认快照可用性的LH主机数量</p>
     * @param array $Data <p>快照异常主机明细，无异常时返回空数组</p>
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
        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("LighthouseCount",$param) and $param["LighthouseCount"] !== null) {
            $this->LighthouseCount = $param["LighthouseCount"];
        }

        if (array_key_exists("ReusableSnapshotCount",$param) and $param["ReusableSnapshotCount"] !== null) {
            $this->ReusableSnapshotCount = $param["ReusableSnapshotCount"];
        }

        if (array_key_exists("SnapshotUnavailableCount",$param) and $param["SnapshotUnavailableCount"] !== null) {
            $this->SnapshotUnavailableCount = $param["SnapshotUnavailableCount"];
        }

        if (array_key_exists("Data",$param) and $param["Data"] !== null) {
            $this->Data = [];
            foreach ($param["Data"] as $key => $value){
                $obj = new VulFixSnapshotPreCheckItem();
                $obj->deserialize($value);
                array_push($this->Data, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
