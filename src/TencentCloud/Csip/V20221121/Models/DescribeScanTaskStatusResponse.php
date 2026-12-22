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
 * DescribeScanTaskStatus返回参数结构体
 *
 * @method array getFailedReasons() 获取<p>失败原因</p>
 * @method void setFailedReasons(array $FailedReasons) 设置<p>失败原因</p>
 * @method string getTaskID() 获取<p>任务ID</p>
 * @method void setTaskID(string $TaskID) 设置<p>任务ID</p>
 * @method string getStatus() 获取<p>任务状态</p><p>枚举值：</p><ul><li>completed： 任务完成</li><li>failed： 任务失败</li><li>running： 任务进行中</li></ul>
 * @method void setStatus(string $Status) 设置<p>任务状态</p><p>枚举值：</p><ul><li>completed： 任务完成</li><li>failed： 任务失败</li><li>running： 任务进行中</li></ul>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeScanTaskStatusResponse extends AbstractModel
{
    /**
     * @var array <p>失败原因</p>
     */
    public $FailedReasons;

    /**
     * @var string <p>任务ID</p>
     */
    public $TaskID;

    /**
     * @var string <p>任务状态</p><p>枚举值：</p><ul><li>completed： 任务完成</li><li>failed： 任务失败</li><li>running： 任务进行中</li></ul>
     */
    public $Status;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $FailedReasons <p>失败原因</p>
     * @param string $TaskID <p>任务ID</p>
     * @param string $Status <p>任务状态</p><p>枚举值：</p><ul><li>completed： 任务完成</li><li>failed： 任务失败</li><li>running： 任务进行中</li></ul>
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
        if (array_key_exists("FailedReasons",$param) and $param["FailedReasons"] !== null) {
            $this->FailedReasons = [];
            foreach ($param["FailedReasons"] as $key => $value){
                $obj = new TaskFailedReason();
                $obj->deserialize($value);
                array_push($this->FailedReasons, $obj);
            }
        }

        if (array_key_exists("TaskID",$param) and $param["TaskID"] !== null) {
            $this->TaskID = $param["TaskID"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
