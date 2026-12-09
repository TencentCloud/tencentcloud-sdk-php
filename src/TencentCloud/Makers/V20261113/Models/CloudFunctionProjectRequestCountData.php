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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 按项目聚合云函数与 Agent 请求数响应体
 *
 * @method string getSite() 获取<p>站点大区：mainland、intl</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSite(string $Site) 设置<p>站点大区：mainland、intl</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method CloudFunctionProjectRequestCountScope getScope() 获取<p>查询作用域</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setScope(CloudFunctionProjectRequestCountScope $Scope) 设置<p>查询作用域</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getStartTime() 获取<p>对齐后的查询起始 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStartTime(integer $StartTime) 设置<p>对齐后的查询起始 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getEndTime() 获取<p>对齐后的查询结束 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEndTime(integer $EndTime) 设置<p>对齐后的查询结束 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getItems() 获取<p>按请求数倒序的项目列表，最多 1000 条</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setItems(array $Items) 设置<p>按请求数倒序的项目列表，最多 1000 条</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class CloudFunctionProjectRequestCountData extends AbstractModel
{
    /**
     * @var string <p>站点大区：mainland、intl</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Site;

    /**
     * @var CloudFunctionProjectRequestCountScope <p>查询作用域</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Scope;

    /**
     * @var integer <p>对齐后的查询起始 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $StartTime;

    /**
     * @var integer <p>对齐后的查询结束 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EndTime;

    /**
     * @var array <p>按请求数倒序的项目列表，最多 1000 条</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Items;

    /**
     * @param string $Site <p>站点大区：mainland、intl</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param CloudFunctionProjectRequestCountScope $Scope <p>查询作用域</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $StartTime <p>对齐后的查询起始 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $EndTime <p>对齐后的查询结束 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Items <p>按请求数倒序的项目列表，最多 1000 条</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("Site",$param) and $param["Site"] !== null) {
            $this->Site = $param["Site"];
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = new CloudFunctionProjectRequestCountScope();
            $this->Scope->deserialize($param["Scope"]);
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("Items",$param) and $param["Items"] !== null) {
            $this->Items = [];
            foreach ($param["Items"] as $key => $value){
                $obj = new CloudFunctionProjectRequestCountItem();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }
    }
}
