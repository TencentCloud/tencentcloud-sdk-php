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
namespace TencentCloud\Cvm\V20170312\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeChcImportTask返回参数结构体
 *
 * @method string getTaskStatus() 获取<p>导入任务状态</p><p>枚举值：</p><ul><li>RUNNING： 导入任务运行中</li><li>SUCCESS： 全部导入成功</li><li>FAILED： 全部导入失败</li><li>PARTIALLY_FAILED： 部分导入失败</li></ul>
 * @method void setTaskStatus(string $TaskStatus) 设置<p>导入任务状态</p><p>枚举值：</p><ul><li>RUNNING： 导入任务运行中</li><li>SUCCESS： 全部导入成功</li><li>FAILED： 全部导入失败</li><li>PARTIALLY_FAILED： 部分导入失败</li></ul>
 * @method array getTaskResultSet() 获取<p>导入任务详情，SN 维度的结果。如果任务为 RUNNING 状态，此字段值为空数组 []</p>
 * @method void setTaskResultSet(array $TaskResultSet) 设置<p>导入任务详情，SN 维度的结果。如果任务为 RUNNING 状态，此字段值为空数组 []</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeChcImportTaskResponse extends AbstractModel
{
    /**
     * @var string <p>导入任务状态</p><p>枚举值：</p><ul><li>RUNNING： 导入任务运行中</li><li>SUCCESS： 全部导入成功</li><li>FAILED： 全部导入失败</li><li>PARTIALLY_FAILED： 部分导入失败</li></ul>
     */
    public $TaskStatus;

    /**
     * @var array <p>导入任务详情，SN 维度的结果。如果任务为 RUNNING 状态，此字段值为空数组 []</p>
     */
    public $TaskResultSet;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $TaskStatus <p>导入任务状态</p><p>枚举值：</p><ul><li>RUNNING： 导入任务运行中</li><li>SUCCESS： 全部导入成功</li><li>FAILED： 全部导入失败</li><li>PARTIALLY_FAILED： 部分导入失败</li></ul>
     * @param array $TaskResultSet <p>导入任务详情，SN 维度的结果。如果任务为 RUNNING 状态，此字段值为空数组 []</p>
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
        if (array_key_exists("TaskStatus",$param) and $param["TaskStatus"] !== null) {
            $this->TaskStatus = $param["TaskStatus"];
        }

        if (array_key_exists("TaskResultSet",$param) and $param["TaskResultSet"] !== null) {
            $this->TaskResultSet = [];
            foreach ($param["TaskResultSet"] as $key => $value){
                $obj = new ChcImportResult();
                $obj->deserialize($value);
                array_push($this->TaskResultSet, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
