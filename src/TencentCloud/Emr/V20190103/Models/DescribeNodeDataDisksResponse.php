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
namespace TencentCloud\Emr\V20190103\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeNodeDataDisks返回参数结构体
 *
 * @method integer getTotalCount() 获取<p>总数量</p>
 * @method void setTotalCount(integer $TotalCount) 设置<p>总数量</p>
 * @method array getCBSList() 获取<p>云盘列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCBSList(array $CBSList) 设置<p>云盘列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getMaxSize() 获取<p>云盘最大容量</p>
 * @method void setMaxSize(integer $MaxSize) 设置<p>云盘最大容量</p>
 * @method integer getMaxThroughputPerformance() 获取<p>云硬盘最大额外性能值</p>
 * @method void setMaxThroughputPerformance(integer $MaxThroughputPerformance) 设置<p>云硬盘最大额外性能值</p>
 * @method array getExtraPerformanceRange() 获取<p>云硬盘可调整额外性能的范围</p>
 * @method void setExtraPerformanceRange(array $ExtraPerformanceRange) 设置<p>云硬盘可调整额外性能的范围</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeNodeDataDisksResponse extends AbstractModel
{
    /**
     * @var integer <p>总数量</p>
     */
    public $TotalCount;

    /**
     * @var array <p>云盘列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CBSList;

    /**
     * @var integer <p>云盘最大容量</p>
     */
    public $MaxSize;

    /**
     * @var integer <p>云硬盘最大额外性能值</p>
     */
    public $MaxThroughputPerformance;

    /**
     * @var array <p>云硬盘可调整额外性能的范围</p>
     */
    public $ExtraPerformanceRange;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $TotalCount <p>总数量</p>
     * @param array $CBSList <p>云盘列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $MaxSize <p>云盘最大容量</p>
     * @param integer $MaxThroughputPerformance <p>云硬盘最大额外性能值</p>
     * @param array $ExtraPerformanceRange <p>云硬盘可调整额外性能的范围</p>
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

        if (array_key_exists("CBSList",$param) and $param["CBSList"] !== null) {
            $this->CBSList = [];
            foreach ($param["CBSList"] as $key => $value){
                $obj = new CBSInstance();
                $obj->deserialize($value);
                array_push($this->CBSList, $obj);
            }
        }

        if (array_key_exists("MaxSize",$param) and $param["MaxSize"] !== null) {
            $this->MaxSize = $param["MaxSize"];
        }

        if (array_key_exists("MaxThroughputPerformance",$param) and $param["MaxThroughputPerformance"] !== null) {
            $this->MaxThroughputPerformance = $param["MaxThroughputPerformance"];
        }

        if (array_key_exists("ExtraPerformanceRange",$param) and $param["ExtraPerformanceRange"] !== null) {
            $this->ExtraPerformanceRange = $param["ExtraPerformanceRange"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
