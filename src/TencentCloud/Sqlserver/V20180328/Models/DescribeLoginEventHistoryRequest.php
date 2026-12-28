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
 * DescribeLoginEventHistory请求参数结构体
 *
 * @method string getInstanceId() 获取实例ID，形如 mssql-xxxxxxxx
 * @method void setInstanceId(string $InstanceId) 设置实例ID，形如 mssql-xxxxxxxx
 * @method string getLoginName() 获取账号名精确匹配；空=全部账号
 * @method void setLoginName(string $LoginName) 设置账号名精确匹配；空=全部账号
 * @method string getActionId() 获取事件代码过滤：LGIS-登录成功 / LGIF-登录失败 / LGO-登出；空=全部
 * @method void setActionId(string $ActionId) 设置事件代码过滤：LGIS-登录成功 / LGIF-登录失败 / LGO-登出；空=全部
 * @method string getStartTime() 获取开始时间（北京时间，格式 YYYY-MM-DD HH:mm:ss）
 * @method void setStartTime(string $StartTime) 设置开始时间（北京时间，格式 YYYY-MM-DD HH:mm:ss）
 * @method string getEndTime() 获取结束时间（北京时间，格式 YYYY-MM-DD HH:mm:ss），与 StartTime 跨度需 < 14 天
 * @method void setEndTime(string $EndTime) 设置结束时间（北京时间，格式 YYYY-MM-DD HH:mm:ss），与 StartTime 跨度需 < 14 天
 * @method integer getPageIndex() 获取页码，取值 [1, 100]，默认 1
 * @method void setPageIndex(integer $PageIndex) 设置页码，取值 [1, 100]，默认 1
 * @method integer getPageSize() 获取每页大小，取值 [1, 200]，默认 20
 * @method void setPageSize(integer $PageSize) 设置每页大小，取值 [1, 200]，默认 20
 * @method string getSortColumn() 获取排序列，当前仅支持 EventTimeLocal，默认 EventTimeLocal
 * @method void setSortColumn(string $SortColumn) 设置排序列，当前仅支持 EventTimeLocal，默认 EventTimeLocal
 * @method string getSortDirection() 获取排序方向（asc-升序，desc-降序），默认 desc
 * @method void setSortDirection(string $SortDirection) 设置排序方向（asc-升序，desc-降序），默认 desc
 */
class DescribeLoginEventHistoryRequest extends AbstractModel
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
     * @var string 事件代码过滤：LGIS-登录成功 / LGIF-登录失败 / LGO-登出；空=全部
     */
    public $ActionId;

    /**
     * @var string 开始时间（北京时间，格式 YYYY-MM-DD HH:mm:ss）
     */
    public $StartTime;

    /**
     * @var string 结束时间（北京时间，格式 YYYY-MM-DD HH:mm:ss），与 StartTime 跨度需 < 14 天
     */
    public $EndTime;

    /**
     * @var integer 页码，取值 [1, 100]，默认 1
     */
    public $PageIndex;

    /**
     * @var integer 每页大小，取值 [1, 200]，默认 20
     */
    public $PageSize;

    /**
     * @var string 排序列，当前仅支持 EventTimeLocal，默认 EventTimeLocal
     */
    public $SortColumn;

    /**
     * @var string 排序方向（asc-升序，desc-降序），默认 desc
     */
    public $SortDirection;

    /**
     * @param string $InstanceId 实例ID，形如 mssql-xxxxxxxx
     * @param string $LoginName 账号名精确匹配；空=全部账号
     * @param string $ActionId 事件代码过滤：LGIS-登录成功 / LGIF-登录失败 / LGO-登出；空=全部
     * @param string $StartTime 开始时间（北京时间，格式 YYYY-MM-DD HH:mm:ss）
     * @param string $EndTime 结束时间（北京时间，格式 YYYY-MM-DD HH:mm:ss），与 StartTime 跨度需 < 14 天
     * @param integer $PageIndex 页码，取值 [1, 100]，默认 1
     * @param integer $PageSize 每页大小，取值 [1, 200]，默认 20
     * @param string $SortColumn 排序列，当前仅支持 EventTimeLocal，默认 EventTimeLocal
     * @param string $SortDirection 排序方向（asc-升序，desc-降序），默认 desc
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

        if (array_key_exists("ActionId",$param) and $param["ActionId"] !== null) {
            $this->ActionId = $param["ActionId"];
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
