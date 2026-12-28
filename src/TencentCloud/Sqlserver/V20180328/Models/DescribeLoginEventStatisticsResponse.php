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
namespace TencentCloud\Sqlserver\V20180328\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeLoginEventStatistics返回参数结构体
 *
 * @method string getInstanceId() 获取实例ID
 * @method void setInstanceId(string $InstanceId) 设置实例ID
 * @method integer getTotalCount() 获取PerLoginEventSet 符合条件的总行数（用于前端分页）
 * @method void setTotalCount(integer $TotalCount) 设置PerLoginEventSet 符合条件的总行数（用于前端分页）
 * @method array getOverallEventSet() 获取整体概览结果集（通常 1 行，不受分页影响）
 * @method void setOverallEventSet(array $OverallEventSet) 设置整体概览结果集（通常 1 行，不受分页影响）
 * @method array getPerLoginEventSet() 获取账号维度聚合结果集（当前页 ≤ PageSize 行）
 * @method void setPerLoginEventSet(array $PerLoginEventSet) 设置账号维度聚合结果集（当前页 ≤ PageSize 行）
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeLoginEventStatisticsResponse extends AbstractModel
{
    /**
     * @var string 实例ID
     */
    public $InstanceId;

    /**
     * @var integer PerLoginEventSet 符合条件的总行数（用于前端分页）
     */
    public $TotalCount;

    /**
     * @var array 整体概览结果集（通常 1 行，不受分页影响）
     */
    public $OverallEventSet;

    /**
     * @var array 账号维度聚合结果集（当前页 ≤ PageSize 行）
     */
    public $PerLoginEventSet;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $InstanceId 实例ID
     * @param integer $TotalCount PerLoginEventSet 符合条件的总行数（用于前端分页）
     * @param array $OverallEventSet 整体概览结果集（通常 1 行，不受分页影响）
     * @param array $PerLoginEventSet 账号维度聚合结果集（当前页 ≤ PageSize 行）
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("OverallEventSet",$param) and $param["OverallEventSet"] !== null) {
            $this->OverallEventSet = [];
            foreach ($param["OverallEventSet"] as $key => $value){
                $obj = new LoginEventOverall();
                $obj->deserialize($value);
                array_push($this->OverallEventSet, $obj);
            }
        }

        if (array_key_exists("PerLoginEventSet",$param) and $param["PerLoginEventSet"] !== null) {
            $this->PerLoginEventSet = [];
            foreach ($param["PerLoginEventSet"] as $key => $value){
                $obj = new LoginEventPerLogin();
                $obj->deserialize($value);
                array_push($this->PerLoginEventSet, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
