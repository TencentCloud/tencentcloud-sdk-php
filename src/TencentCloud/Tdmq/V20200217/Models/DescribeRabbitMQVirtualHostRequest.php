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
namespace TencentCloud\Tdmq\V20200217\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeRabbitMQVirtualHost请求参数结构体
 *
 * @method string getInstanceId() 获取<p>集群实例Id</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>集群实例Id</p>
 * @method string getVirtualHost() 获取<p>vhost名,不传则查询全部</p>
 * @method void setVirtualHost(string $VirtualHost) 设置<p>vhost名,不传则查询全部</p>
 * @method integer getOffset() 获取<p>分页Offset</p>
 * @method void setOffset(integer $Offset) 设置<p>分页Offset</p>
 * @method integer getLimit() 获取<p>分页Limit</p>
 * @method void setLimit(integer $Limit) 设置<p>分页Limit</p>
 * @method Filter getFilters() 获取<p>search-virtual-host：vhost名称模糊查询，之前前缀和后缀匹配</p>
 * @method void setFilters(Filter $Filters) 设置<p>search-virtual-host：vhost名称模糊查询，之前前缀和后缀匹配</p>
 * @method string getSortElement() 获取<p>排序依据的字段：<br>MessageHeapCount - 消息堆积数；<br>MessageRateInOut - 生产消费速率之和；<br>MessageRateIn - 生产速率；<br>MessageRateOut - 消费速率；</p>
 * @method void setSortElement(string $SortElement) 设置<p>排序依据的字段：<br>MessageHeapCount - 消息堆积数；<br>MessageRateInOut - 生产消费速率之和；<br>MessageRateIn - 生产速率；<br>MessageRateOut - 消费速率；</p>
 * @method string getSortOrder() 获取<p>排序顺序，ascend 或 descend</p>
 * @method void setSortOrder(string $SortOrder) 设置<p>排序顺序，ascend 或 descend</p>
 */
class DescribeRabbitMQVirtualHostRequest extends AbstractModel
{
    /**
     * @var string <p>集群实例Id</p>
     */
    public $InstanceId;

    /**
     * @var string <p>vhost名,不传则查询全部</p>
     */
    public $VirtualHost;

    /**
     * @var integer <p>分页Offset</p>
     */
    public $Offset;

    /**
     * @var integer <p>分页Limit</p>
     */
    public $Limit;

    /**
     * @var Filter <p>search-virtual-host：vhost名称模糊查询，之前前缀和后缀匹配</p>
     */
    public $Filters;

    /**
     * @var string <p>排序依据的字段：<br>MessageHeapCount - 消息堆积数；<br>MessageRateInOut - 生产消费速率之和；<br>MessageRateIn - 生产速率；<br>MessageRateOut - 消费速率；</p>
     */
    public $SortElement;

    /**
     * @var string <p>排序顺序，ascend 或 descend</p>
     */
    public $SortOrder;

    /**
     * @param string $InstanceId <p>集群实例Id</p>
     * @param string $VirtualHost <p>vhost名,不传则查询全部</p>
     * @param integer $Offset <p>分页Offset</p>
     * @param integer $Limit <p>分页Limit</p>
     * @param Filter $Filters <p>search-virtual-host：vhost名称模糊查询，之前前缀和后缀匹配</p>
     * @param string $SortElement <p>排序依据的字段：<br>MessageHeapCount - 消息堆积数；<br>MessageRateInOut - 生产消费速率之和；<br>MessageRateIn - 生产速率；<br>MessageRateOut - 消费速率；</p>
     * @param string $SortOrder <p>排序顺序，ascend 或 descend</p>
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

        if (array_key_exists("VirtualHost",$param) and $param["VirtualHost"] !== null) {
            $this->VirtualHost = $param["VirtualHost"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = new Filter();
            $this->Filters->deserialize($param["Filters"]);
        }

        if (array_key_exists("SortElement",$param) and $param["SortElement"] !== null) {
            $this->SortElement = $param["SortElement"];
        }

        if (array_key_exists("SortOrder",$param) and $param["SortOrder"] !== null) {
            $this->SortOrder = $param["SortOrder"];
        }
    }
}
