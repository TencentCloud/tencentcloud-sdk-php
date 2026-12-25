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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeBillingResourceGroupRunningJobs返回参数结构体
 *
 * @method array getResourceGroupRunningJobInfos() 获取<p>资源组运行中的任务信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResourceGroupRunningJobInfos(array $ResourceGroupRunningJobInfos) 设置<p>资源组运行中的任务信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getResourceGroupJobInfos() 获取<p>资源组中调度的任务信息</p>
 * @method void setResourceGroupJobInfos(array $ResourceGroupJobInfos) 设置<p>资源组中调度的任务信息</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeBillingResourceGroupRunningJobsResponse extends AbstractModel
{
    /**
     * @var array <p>资源组运行中的任务信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ResourceGroupRunningJobInfos;

    /**
     * @var array <p>资源组中调度的任务信息</p>
     */
    public $ResourceGroupJobInfos;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $ResourceGroupRunningJobInfos <p>资源组运行中的任务信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $ResourceGroupJobInfos <p>资源组中调度的任务信息</p>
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
        if (array_key_exists("ResourceGroupRunningJobInfos",$param) and $param["ResourceGroupRunningJobInfos"] !== null) {
            $this->ResourceGroupRunningJobInfos = [];
            foreach ($param["ResourceGroupRunningJobInfos"] as $key => $value){
                $obj = new ResourceGroupRunningJobInfo();
                $obj->deserialize($value);
                array_push($this->ResourceGroupRunningJobInfos, $obj);
            }
        }

        if (array_key_exists("ResourceGroupJobInfos",$param) and $param["ResourceGroupJobInfos"] !== null) {
            $this->ResourceGroupJobInfos = [];
            foreach ($param["ResourceGroupJobInfos"] as $key => $value){
                $obj = new ResourceGroupJobInfo();
                $obj->deserialize($value);
                array_push($this->ResourceGroupJobInfos, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
