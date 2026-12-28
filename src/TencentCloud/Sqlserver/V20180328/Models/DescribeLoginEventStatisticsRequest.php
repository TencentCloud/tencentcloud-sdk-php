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
 * DescribeLoginEventStatistics请求参数结构体
 *
 * @method string getInstanceId() 获取实例ID，形如 mssql-xxxxxxxx
 * @method void setInstanceId(string $InstanceId) 设置实例ID，形如 mssql-xxxxxxxx
 * @method string getLoginName() 获取账号名精确匹配；空=全部账号
 * @method void setLoginName(string $LoginName) 设置账号名精确匹配；空=全部账号
 * @method string getStartTime() 获取开始时间（北京时间，格式 YYYY-MM-DD HH:mm:ss）；空=最近 7 天
 * @method void setStartTime(string $StartTime) 设置开始时间（北京时间，格式 YYYY-MM-DD HH:mm:ss）；空=最近 7 天
 * @method string getEndTime() 获取结束时间（北京时间，格式 YYYY-MM-DD HH:mm:ss）；空=当前时间
 * @method void setEndTime(string $EndTime) 设置结束时间（北京时间，格式 YYYY-MM-DD HH:mm:ss）；空=当前时间
 * @method integer getPageIndex() 获取PerLoginEventSet 分页页码，取值 [1, 100]，默认 1
 * @method void setPageIndex(integer $PageIndex) 设置PerLoginEventSet 分页页码，取值 [1, 100]，默认 1
 * @method integer getPageSize() 获取PerLoginEventSet 每页大小，取值 [1, 200]，默认 20
 * @method void setPageSize(integer $PageSize) 设置PerLoginEventSet 每页大小，取值 [1, 200]，默认 20
 * @method string getSortColumn() 获取PerLoginEventSet 排序列，当前仅支持 LoginName，默认 LoginName
 * @method void setSortColumn(string $SortColumn) 设置PerLoginEventSet 排序列，当前仅支持 LoginName，默认 LoginName
 * @method string getSortDirection() 获取PerLoginEventSet 排序方向（asc-升序，desc-降序），默认 asc
 * @method void setSortDirection(string $SortDirection) 设置PerLoginEventSet 排序方向（asc-升序，desc-降序），默认 asc
 */
class DescribeLoginEventStatisticsRequest extends AbstractModel
{
    /**
     * @var string 实例ID，形如 mssql-xxxxxxxx
     */
    public $InstanceId;

    /**
     * @var string 账号名精确匹配；空=全部账号
     */
    public $LoginName;

    /**
     * @var string 开始时间（北京时间，格式 YYYY-MM-DD HH:mm:ss）；空=最近 7 天
     */
    public $StartTime;

    /**
     * @var string 结束时间（北京时间，格式 YYYY-MM-DD HH:mm:ss）；空=当前时间
     */
    public $EndTime;

    /**
     * @var integer PerLoginEventSet 分页页码，取值 [1, 100]，默认 1
     */
    public $PageIndex;

    /**
     * @var integer PerLoginEventSet 每页大小，取值 [1, 200]，默认 20
     */
    public $PageSize;

    /**
     * @var string PerLoginEventSet 排序列，当前仅支持 LoginName，默认 LoginName
     */
    public $SortColumn;

    /**
     * @var string PerLoginEventSet 排序方向（asc-升序，desc-降序），默认 asc
     */
    public $SortDirection;

    /**
     * @param string $InstanceId 实例ID，形如 mssql-xxxxxxxx
     * @param string $LoginName 账号名精确匹配；空=全部账号
     * @param string $StartTime 开始时间（北京时间，格式 YYYY-MM-DD HH:mm:ss）；空=最近 7 天
     * @param string $EndTime 结束时间（北京时间，格式 YYYY-MM-DD HH:mm:ss）；空=当前时间
     * @param integer $PageIndex PerLoginEventSet 分页页码，取值 [1, 100]，默认 1
     * @param integer $PageSize PerLoginEventSet 每页大小，取值 [1, 200]，默认 20
     * @param string $SortColumn PerLoginEventSet 排序列，当前仅支持 LoginName，默认 LoginName
     * @param string $SortDirection PerLoginEventSet 排序方向（asc-升序，desc-降序），默认 asc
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

        if (array_key_exists("LoginName",$param) and $param["LoginName"] !== null) {
            $this->LoginName = $param["LoginName"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("PageIndex",$param) and $param["PageIndex"] !== null) {
            $this->PageIndex = $param["PageIndex"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("SortColumn",$param) and $param["SortColumn"] !== null) {
            $this->SortColumn = $param["SortColumn"];
        }

        if (array_key_exists("SortDirection",$param) and $param["SortDirection"] !== null) {
            $this->SortDirection = $param["SortDirection"];
        }
    }
}
