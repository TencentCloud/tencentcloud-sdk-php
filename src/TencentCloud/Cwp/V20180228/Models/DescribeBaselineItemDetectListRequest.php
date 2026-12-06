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
namespace TencentCloud\Cwp\V20180228\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeBaselineItemDetectList请求参数结构体
 *
 * @method array getFilters() 获取<li>HostId - string - 是否必填：否 - 主机Id</li><li>RuleId - int64 - 是否必填：否 - 规则Id</li><li>PolicyId - int64 - 是否必填：否 - 规则Id</li><li>ItemName - string - 是否必填：否 - 项名称</li><li>DetectStatus - int - 是否必填：否 - 检测状态</li><li>Level - int - 是否必填：否 - 风险等级</li><li>StartTime - string - 是否必填：否 - 开始时间</li><li>EndTime - string - 是否必填：否 - 结束时间</li>
 * @method void setFilters(array $Filters) 设置<li>HostId - string - 是否必填：否 - 主机Id</li><li>RuleId - int64 - 是否必填：否 - 规则Id</li><li>PolicyId - int64 - 是否必填：否 - 规则Id</li><li>ItemName - string - 是否必填：否 - 项名称</li><li>DetectStatus - int - 是否必填：否 - 检测状态</li><li>Level - int - 是否必填：否 - 风险等级</li><li>StartTime - string - 是否必填：否 - 开始时间</li><li>EndTime - string - 是否必填：否 - 结束时间</li>
 * @method integer getLimit() 获取<p>限制条数,默认10,最大100</p>
 * @method void setLimit(integer $Limit) 设置<p>限制条数,默认10,最大100</p>
 * @method integer getOffset() 获取<p>偏移量,默认0</p>
 * @method void setOffset(integer $Offset) 设置<p>偏移量,默认0</p>
 * @method string getOrder() 获取<p>排序方式: [ASC:升序|DESC:降序]</p>
 * @method void setOrder(string $Order) 设置<p>排序方式: [ASC:升序|DESC:降序]</p>
 * @method string getBy() 获取<p>可选排序列: [HostCount|FirstTime|LastTime]</p>
 * @method void setBy(string $By) 设置<p>可选排序列: [HostCount|FirstTime|LastTime]</p>
 */
class DescribeBaselineItemDetectListRequest extends AbstractModel
{
    /**
     * @var array <li>HostId - string - 是否必填：否 - 主机Id</li><li>RuleId - int64 - 是否必填：否 - 规则Id</li><li>PolicyId - int64 - 是否必填：否 - 规则Id</li><li>ItemName - string - 是否必填：否 - 项名称</li><li>DetectStatus - int - 是否必填：否 - 检测状态</li><li>Level - int - 是否必填：否 - 风险等级</li><li>StartTime - string - 是否必填：否 - 开始时间</li><li>EndTime - string - 是否必填：否 - 结束时间</li>
     */
    public $Filters;

    /**
     * @var integer <p>限制条数,默认10,最大100</p>
     */
    public $Limit;

    /**
     * @var integer <p>偏移量,默认0</p>
     */
    public $Offset;

    /**
     * @var string <p>排序方式: [ASC:升序|DESC:降序]</p>
     */
    public $Order;

    /**
     * @var string <p>可选排序列: [HostCount|FirstTime|LastTime]</p>
     */
    public $By;

    /**
     * @param array $Filters <li>HostId - string - 是否必填：否 - 主机Id</li><li>RuleId - int64 - 是否必填：否 - 规则Id</li><li>PolicyId - int64 - 是否必填：否 - 规则Id</li><li>ItemName - string - 是否必填：否 - 项名称</li><li>DetectStatus - int - 是否必填：否 - 检测状态</li><li>Level - int - 是否必填：否 - 风险等级</li><li>StartTime - string - 是否必填：否 - 开始时间</li><li>EndTime - string - 是否必填：否 - 结束时间</li>
     * @param integer $Limit <p>限制条数,默认10,最大100</p>
     * @param integer $Offset <p>偏移量,默认0</p>
     * @param string $Order <p>排序方式: [ASC:升序|DESC:降序]</p>
     * @param string $By <p>可选排序列: [HostCount|FirstTime|LastTime]</p>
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
        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Order",$param) and $param["Order"] !== null) {
            $this->Order = $param["Order"];
        }

        if (array_key_exists("By",$param) and $param["By"] !== null) {
            $this->By = $param["By"];
        }
    }
}
