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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeAIGWMAGList请求参数结构体
 *
 * @method string getGatewayId() 获取<p>网关实例id</p>
 * @method void setGatewayId(string $GatewayId) 设置<p>网关实例id</p>
 * @method integer getLimit() 获取<p>每页条数</p>
 * @method void setLimit(integer $Limit) 设置<p>每页条数</p>
 * @method integer getOffset() 获取<p>起始位置</p>
 * @method void setOffset(integer $Offset) 设置<p>起始位置</p>
 * @method array getFilters() 获取<p>过滤条件：支持 Name（MAG 名称）/ ModelName（模型名称，如 gpt-4o）/ Provider（供应商）</p>
 * @method void setFilters(array $Filters) 设置<p>过滤条件：支持 Name（MAG 名称）/ ModelName（模型名称，如 gpt-4o）/ Provider（供应商）</p>
 */
class DescribeAIGWMAGListRequest extends AbstractModel
{
    /**
     * @var string <p>网关实例id</p>
     */
    public $GatewayId;

    /**
     * @var integer <p>每页条数</p>
     */
    public $Limit;

    /**
     * @var integer <p>起始位置</p>
     */
    public $Offset;

    /**
     * @var array <p>过滤条件：支持 Name（MAG 名称）/ ModelName（模型名称，如 gpt-4o）/ Provider（供应商）</p>
     */
    public $Filters;

    /**
     * @param string $GatewayId <p>网关实例id</p>
     * @param integer $Limit <p>每页条数</p>
     * @param integer $Offset <p>起始位置</p>
     * @param array $Filters <p>过滤条件：支持 Name（MAG 名称）/ ModelName（模型名称，如 gpt-4o）/ Provider（供应商）</p>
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
        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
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
