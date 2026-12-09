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
namespace TencentCloud\Scf\V20180416\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ListTriggers请求参数结构体
 *
 * @method string getFunctionName() 获取<p>函数名称</p>
 * @method void setFunctionName(string $FunctionName) 设置<p>函数名称</p>
 * @method string getNamespace() 获取<p>命名空间，默认是default</p>
 * @method void setNamespace(string $Namespace) 设置<p>命名空间，默认是default</p>
 * @method integer getOffset() 获取<p>数据偏移量，取值为非负整数，默认值为 0。</p>
 * @method void setOffset(integer $Offset) 设置<p>数据偏移量，取值为非负整数，默认值为 0。</p>
 * @method integer getLimit() 获取<p>返回数据长度，取值为非负整数，默认值为 20。传入 0 时返回空列表，TotalCount 仍返回符合查询条件的总数。</p>
 * @method void setLimit(integer $Limit) 设置<p>返回数据长度，取值为非负整数，默认值为 20。传入 0 时返回空列表，TotalCount 仍返回符合查询条件的总数。</p>
 * @method string getOrderBy() 获取<p>根据哪个字段进行返回结果排序,支持以下字段：add_time，mod_time，默认mod_time</p>
 * @method void setOrderBy(string $OrderBy) 设置<p>根据哪个字段进行返回结果排序,支持以下字段：add_time，mod_time，默认mod_time</p>
 * @method string getOrder() 获取<p>以升序还是降序的方式返回结果，可选值 ASC 和 DESC，默认DESC</p>
 * @method void setOrder(string $Order) 设置<p>以升序还是降序的方式返回结果，可选值 ASC 和 DESC，默认DESC</p>
 * @method array getFilters() 获取<ul><li>Qualifier: 函数版本，别名</li><li>TriggerName: 函数触发器名称</li><li>Description: 函数触发器描述</li></ul>
 * @method void setFilters(array $Filters) 设置<ul><li>Qualifier: 函数版本，别名</li><li>TriggerName: 函数触发器名称</li><li>Description: 函数触发器描述</li></ul>
 */
class ListTriggersRequest extends AbstractModel
{
    /**
     * @var string <p>函数名称</p>
     */
    public $FunctionName;

    /**
     * @var string <p>命名空间，默认是default</p>
     */
    public $Namespace;

    /**
     * @var integer <p>数据偏移量，取值为非负整数，默认值为 0。</p>
     */
    public $Offset;

    /**
     * @var integer <p>返回数据长度，取值为非负整数，默认值为 20。传入 0 时返回空列表，TotalCount 仍返回符合查询条件的总数。</p>
     */
    public $Limit;

    /**
     * @var string <p>根据哪个字段进行返回结果排序,支持以下字段：add_time，mod_time，默认mod_time</p>
     */
    public $OrderBy;

    /**
     * @var string <p>以升序还是降序的方式返回结果，可选值 ASC 和 DESC，默认DESC</p>
     */
    public $Order;

    /**
     * @var array <ul><li>Qualifier: 函数版本，别名</li><li>TriggerName: 函数触发器名称</li><li>Description: 函数触发器描述</li></ul>
     */
    public $Filters;

    /**
     * @param string $FunctionName <p>函数名称</p>
     * @param string $Namespace <p>命名空间，默认是default</p>
     * @param integer $Offset <p>数据偏移量，取值为非负整数，默认值为 0。</p>
     * @param integer $Limit <p>返回数据长度，取值为非负整数，默认值为 20。传入 0 时返回空列表，TotalCount 仍返回符合查询条件的总数。</p>
     * @param string $OrderBy <p>根据哪个字段进行返回结果排序,支持以下字段：add_time，mod_time，默认mod_time</p>
     * @param string $Order <p>以升序还是降序的方式返回结果，可选值 ASC 和 DESC，默认DESC</p>
     * @param array $Filters <ul><li>Qualifier: 函数版本，别名</li><li>TriggerName: 函数触发器名称</li><li>Description: 函数触发器描述</li></ul>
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
        if (array_key_exists("FunctionName",$param) and $param["FunctionName"] !== null) {
            $this->FunctionName = $param["FunctionName"];
        }

        if (array_key_exists("Namespace",$param) and $param["Namespace"] !== null) {
            $this->Namespace = $param["Namespace"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("OrderBy",$param) and $param["OrderBy"] !== null) {
            $this->OrderBy = $param["OrderBy"];
        }

        if (array_key_exists("Order",$param) and $param["Order"] !== null) {
            $this->Order = $param["Order"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }
    }
}
