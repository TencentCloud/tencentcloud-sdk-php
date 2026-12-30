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
namespace TencentCloud\Fwm\V20250611\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeAclTemplates请求参数结构体
 *
 * @method array getFilters() 获取<p>Filters 统一筛选条件，支持以下 Name：      </p><ul><li>&quot;Scope&quot;        Values=[&quot;1&quot;]          可使用范围: 1-边界防火墙, 2-企业安全组（不传=全部）       </li><li>&quot;TemplateType&quot; Values=[&quot;1&quot;]          模板类型: 1-IP, 5-域名, 6-端口（不传=全部）     </li><li>&quot;TemplateId&quot;   Values=[&quot;fwmipt-xxx&quot;] 模板ID（OperatorType=9 模糊 / 1,7 精确）     </li><li>&quot;TemplateName&quot; Values=[&quot;xxx&quot;]        模板名称（OperatorType=9 模糊 / 1,7 精确）     </li><li>&quot;TemplateDesc&quot; Values=[&quot;xxx&quot;]        模板描述（同上）     </li><li>&quot;Common&quot;       Values=[&quot;关键词&quot;]     名称/ID/描述 全局模糊   OperatorType: 1=等于, 7=in, 9=模糊匹配。</li><li>不传或空数组时返回该 admin 名下全部模板。</li></ul>
 * @method void setFilters(array $Filters) 设置<p>Filters 统一筛选条件，支持以下 Name：      </p><ul><li>&quot;Scope&quot;        Values=[&quot;1&quot;]          可使用范围: 1-边界防火墙, 2-企业安全组（不传=全部）       </li><li>&quot;TemplateType&quot; Values=[&quot;1&quot;]          模板类型: 1-IP, 5-域名, 6-端口（不传=全部）     </li><li>&quot;TemplateId&quot;   Values=[&quot;fwmipt-xxx&quot;] 模板ID（OperatorType=9 模糊 / 1,7 精确）     </li><li>&quot;TemplateName&quot; Values=[&quot;xxx&quot;]        模板名称（OperatorType=9 模糊 / 1,7 精确）     </li><li>&quot;TemplateDesc&quot; Values=[&quot;xxx&quot;]        模板描述（同上）     </li><li>&quot;Common&quot;       Values=[&quot;关键词&quot;]     名称/ID/描述 全局模糊   OperatorType: 1=等于, 7=in, 9=模糊匹配。</li><li>不传或空数组时返回该 admin 名下全部模板。</li></ul>
 * @method integer getOffset() 获取<p>分页偏移，默认0</p>
 * @method void setOffset(integer $Offset) 设置<p>分页偏移，默认0</p>
 * @method integer getLimit() 获取<p>分页大小，默认20，最大100</p>
 * @method void setLimit(integer $Limit) 设置<p>分页大小，默认20，最大100</p>
 * @method string getOrder() 获取<p>排序顺序 ASC DESC</p>
 * @method void setOrder(string $Order) 设置<p>排序顺序 ASC DESC</p>
 * @method string getBy() 获取<p>排序字段 CreateTime/UpadteTime/ReplicaCount</p>
 * @method void setBy(string $By) 设置<p>排序字段 CreateTime/UpadteTime/ReplicaCount</p>
 */
class DescribeAclTemplatesRequest extends AbstractModel
{
    /**
     * @var array <p>Filters 统一筛选条件，支持以下 Name：      </p><ul><li>&quot;Scope&quot;        Values=[&quot;1&quot;]          可使用范围: 1-边界防火墙, 2-企业安全组（不传=全部）       </li><li>&quot;TemplateType&quot; Values=[&quot;1&quot;]          模板类型: 1-IP, 5-域名, 6-端口（不传=全部）     </li><li>&quot;TemplateId&quot;   Values=[&quot;fwmipt-xxx&quot;] 模板ID（OperatorType=9 模糊 / 1,7 精确）     </li><li>&quot;TemplateName&quot; Values=[&quot;xxx&quot;]        模板名称（OperatorType=9 模糊 / 1,7 精确）     </li><li>&quot;TemplateDesc&quot; Values=[&quot;xxx&quot;]        模板描述（同上）     </li><li>&quot;Common&quot;       Values=[&quot;关键词&quot;]     名称/ID/描述 全局模糊   OperatorType: 1=等于, 7=in, 9=模糊匹配。</li><li>不传或空数组时返回该 admin 名下全部模板。</li></ul>
     */
    public $Filters;

    /**
     * @var integer <p>分页偏移，默认0</p>
     */
    public $Offset;

    /**
     * @var integer <p>分页大小，默认20，最大100</p>
     */
    public $Limit;

    /**
     * @var string <p>排序顺序 ASC DESC</p>
     */
    public $Order;

    /**
     * @var string <p>排序字段 CreateTime/UpadteTime/ReplicaCount</p>
     */
    public $By;

    /**
     * @param array $Filters <p>Filters 统一筛选条件，支持以下 Name：      </p><ul><li>&quot;Scope&quot;        Values=[&quot;1&quot;]          可使用范围: 1-边界防火墙, 2-企业安全组（不传=全部）       </li><li>&quot;TemplateType&quot; Values=[&quot;1&quot;]          模板类型: 1-IP, 5-域名, 6-端口（不传=全部）     </li><li>&quot;TemplateId&quot;   Values=[&quot;fwmipt-xxx&quot;] 模板ID（OperatorType=9 模糊 / 1,7 精确）     </li><li>&quot;TemplateName&quot; Values=[&quot;xxx&quot;]        模板名称（OperatorType=9 模糊 / 1,7 精确）     </li><li>&quot;TemplateDesc&quot; Values=[&quot;xxx&quot;]        模板描述（同上）     </li><li>&quot;Common&quot;       Values=[&quot;关键词&quot;]     名称/ID/描述 全局模糊   OperatorType: 1=等于, 7=in, 9=模糊匹配。</li><li>不传或空数组时返回该 admin 名下全部模板。</li></ul>
     * @param integer $Offset <p>分页偏移，默认0</p>
     * @param integer $Limit <p>分页大小，默认20，最大100</p>
     * @param string $Order <p>排序顺序 ASC DESC</p>
     * @param string $By <p>排序字段 CreateTime/UpadteTime/ReplicaCount</p>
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
                $obj = new CommonFilter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Order",$param) and $param["Order"] !== null) {
            $this->Order = $param["Order"];
        }

        if (array_key_exists("By",$param) and $param["By"] !== null) {
            $this->By = $param["By"];
        }
    }
}
