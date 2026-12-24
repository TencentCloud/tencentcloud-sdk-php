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
 * DescribeLogAnalysisAccessSyncTask返回参数结构体
 *
 * @method string getTaskId() 获取<p>任务id</p>
 * @method void setTaskId(string $TaskId) 设置<p>任务id</p>
 * @method integer getStatus() 获取<p>任务状态</p>枚举值：0：执行中1：已完成2：失败3：超时
 * @method void setStatus(integer $Status) 设置<p>任务状态</p>枚举值：0：执行中1：已完成2：失败3：超时
 * @method integer getSuccessCount() 获取<p>成功数目</p>
 * @method void setSuccessCount(integer $SuccessCount) 设置<p>成功数目</p>
 * @method integer getFailCount() 获取<p>失败数目</p>
 * @method void setFailCount(integer $FailCount) 设置<p>失败数目</p>
 * @method array getAppIdResults() 获取<p>各账号同步结果</p>
 * @method void setAppIdResults(array $AppIdResults) 设置<p>各账号同步结果</p>
 * @method string getErrMsg() 获取<p>错误信息</p>
 * @method void setErrMsg(string $ErrMsg) 设置<p>错误信息</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeLogAnalysisAccessSyncTaskResponse extends AbstractModel
{
    /**
     * @var string <p>任务id</p>
     */
    public $TaskId;

    /**
     * @var integer <p>任务状态</p>枚举值：0：执行中1：已完成2：失败3：超时
     */
    public $Status;

    /**
     * @var integer <p>成功数目</p>
     */
    public $SuccessCount;

    /**
     * @var integer <p>失败数目</p>
     */
    public $FailCount;

    /**
     * @var array <p>各账号同步结果</p>
     */
    public $AppIdResults;

    /**
     * @var string <p>错误信息</p>
     */
    public $ErrMsg;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $TaskId <p>任务id</p>
     * @param integer $Status <p>任务状态</p>枚举值：0：执行中1：已完成2：失败3：超时
     * @param integer $SuccessCount <p>成功数目</p>
     * @param integer $FailCount <p>失败数目</p>
     * @param array $AppIdResults <p>各账号同步结果</p>
     * @param string $ErrMsg <p>错误信息</p>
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
        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("SuccessCount",$param) and $param["SuccessCount"] !== null) {
            $this->SuccessCount = $param["SuccessCount"];
        }

        if (array_key_exists("FailCount",$param) and $param["FailCount"] !== null) {
            $this->FailCount = $param["FailCount"];
        }

        if (array_key_exists("AppIdResults",$param) and $param["AppIdResults"] !== null) {
            $this->AppIdResults = [];
            foreach ($param["AppIdResults"] as $key => $value){
                $obj = new LogAccessSyncResult();
                $obj->deserialize($value);
                array_push($this->AppIdResults, $obj);
            }
        }

        if (array_key_exists("ErrMsg",$param) and $param["ErrMsg"] !== null) {
            $this->ErrMsg = $param["ErrMsg"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
