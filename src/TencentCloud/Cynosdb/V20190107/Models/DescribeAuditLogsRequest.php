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
namespace TencentCloud\Cynosdb\V20190107\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeAuditLogs请求参数结构体
 *
 * @method string getInstanceId() 获取<p>实例 ID。</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例 ID。</p>
 * @method string getStartTime() 获取<p>开始时间，格式为：&quot;2017-07-12 10:29:20&quot;。</p>
 * @method void setStartTime(string $StartTime) 设置<p>开始时间，格式为：&quot;2017-07-12 10:29:20&quot;。</p>
 * @method string getEndTime() 获取<p>结束时间，格式为：&quot;2017-07-12 10:29:20&quot;。</p>
 * @method void setEndTime(string $EndTime) 设置<p>结束时间，格式为：&quot;2017-07-12 10:29:20&quot;。</p>
 * @method string getOrder() 获取<p>排序方式。支持值包括：&quot;ASC&quot; - 升序，&quot;DESC&quot; - 降序。</p>
 * @method void setOrder(string $Order) 设置<p>排序方式。支持值包括：&quot;ASC&quot; - 升序，&quot;DESC&quot; - 降序。</p>
 * @method string getOrderBy() 获取<p>排序字段。支持值包括：<br>&quot;timestamp&quot; - 时间戳；<br>&quot;affectRows&quot; - 影响行数；<br>&quot;execTime&quot; - 执行时间。</p>
 * @method void setOrderBy(string $OrderBy) 设置<p>排序字段。支持值包括：<br>&quot;timestamp&quot; - 时间戳；<br>&quot;affectRows&quot; - 影响行数；<br>&quot;execTime&quot; - 执行时间。</p>
 * @method AuditLogFilter getFilter() 获取<p>已废弃。</p>
 * @method void setFilter(AuditLogFilter $Filter) 设置<p>已废弃。</p>
 * @method integer getLimit() 获取<p>分页参数，单次返回的数据条数。默认值为100，最大值为100。</p>
 * @method void setLimit(integer $Limit) 设置<p>分页参数，单次返回的数据条数。默认值为100，最大值为100。</p>
 * @method integer getOffset() 获取<p>分页偏移量。<br>说明：Limit 和 Offset 的取值之和需小于等于65536。</p>
 * @method void setOffset(integer $Offset) 设置<p>分页偏移量。<br>说明：Limit 和 Offset 的取值之和需小于等于65536。</p>
 * @method array getLogFilter() 获取<p>过滤条件。多个值之间是且的关系。</p>
 * @method void setLogFilter(array $LogFilter) 设置<p>过滤条件。多个值之间是且的关系。</p>
 */
class DescribeAuditLogsRequest extends AbstractModel
{
    /**
     * @var string <p>实例 ID。</p>
     */
    public $InstanceId;

    /**
     * @var string <p>开始时间，格式为：&quot;2017-07-12 10:29:20&quot;。</p>
     */
    public $StartTime;

    /**
     * @var string <p>结束时间，格式为：&quot;2017-07-12 10:29:20&quot;。</p>
     */
    public $EndTime;

    /**
     * @var string <p>排序方式。支持值包括：&quot;ASC&quot; - 升序，&quot;DESC&quot; - 降序。</p>
     */
    public $Order;

    /**
     * @var string <p>排序字段。支持值包括：<br>&quot;timestamp&quot; - 时间戳；<br>&quot;affectRows&quot; - 影响行数；<br>&quot;execTime&quot; - 执行时间。</p>
     */
    public $OrderBy;

    /**
     * @var AuditLogFilter <p>已废弃。</p>
     * @deprecated
     */
    public $Filter;

    /**
     * @var integer <p>分页参数，单次返回的数据条数。默认值为100，最大值为100。</p>
     */
    public $Limit;

    /**
     * @var integer <p>分页偏移量。<br>说明：Limit 和 Offset 的取值之和需小于等于65536。</p>
     */
    public $Offset;

    /**
     * @var array <p>过滤条件。多个值之间是且的关系。</p>
     */
    public $LogFilter;

    /**
     * @param string $InstanceId <p>实例 ID。</p>
     * @param string $StartTime <p>开始时间，格式为：&quot;2017-07-12 10:29:20&quot;。</p>
     * @param string $EndTime <p>结束时间，格式为：&quot;2017-07-12 10:29:20&quot;。</p>
     * @param string $Order <p>排序方式。支持值包括：&quot;ASC&quot; - 升序，&quot;DESC&quot; - 降序。</p>
     * @param string $OrderBy <p>排序字段。支持值包括：<br>&quot;timestamp&quot; - 时间戳；<br>&quot;affectRows&quot; - 影响行数；<br>&quot;execTime&quot; - 执行时间。</p>
     * @param AuditLogFilter $Filter <p>已废弃。</p>
     * @param integer $Limit <p>分页参数，单次返回的数据条数。默认值为100，最大值为100。</p>
     * @param integer $Offset <p>分页偏移量。<br>说明：Limit 和 Offset 的取值之和需小于等于65536。</p>
     * @param array $LogFilter <p>过滤条件。多个值之间是且的关系。</p>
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

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("Order",$param) and $param["Order"] !== null) {
            $this->Order = $param["Order"];
        }

        if (array_key_exists("OrderBy",$param) and $param["OrderBy"] !== null) {
            $this->OrderBy = $param["OrderBy"];
        }

        if (array_key_exists("Filter",$param) and $param["Filter"] !== null) {
            $this->Filter = new AuditLogFilter();
            $this->Filter->deserialize($param["Filter"]);
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("LogFilter",$param) and $param["LogFilter"] !== null) {
            $this->LogFilter = [];
            foreach ($param["LogFilter"] as $key => $value){
                $obj = new InstanceAuditLogFilter();
                $obj->deserialize($value);
                array_push($this->LogFilter, $obj);
            }
        }
    }
}
