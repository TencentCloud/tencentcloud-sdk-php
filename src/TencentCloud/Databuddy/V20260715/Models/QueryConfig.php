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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * SQL脚本配置
 *
 * @method string getAdvanceConfig() 获取<p>SQL脚本高级配置，base64</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAdvanceConfig(string $AdvanceConfig) 设置<p>SQL脚本高级配置，base64</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDefaultCatalog() 获取<p>SQL脚本默认catalog</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDefaultCatalog(string $DefaultCatalog) 设置<p>SQL脚本默认catalog</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDefaultSchema() 获取<p>SQL脚本默认schema</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDefaultSchema(string $DefaultSchema) 设置<p>SQL脚本默认schema</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getExtraParams() 获取<p>SQL脚本额外参数，json字符串</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setExtraParams(string $ExtraParams) 设置<p>SQL脚本额外参数，json字符串</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getParams() 获取<p>SQL脚本参数信息，json字符串</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setParams(string $Params) 设置<p>SQL脚本参数信息，json字符串</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getResourceId() 获取<p>SQL脚本绑定的资源组ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResourceId(string $ResourceId) 设置<p>SQL脚本绑定的资源组ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSqlSyntax() 获取<p>SQL脚本语法标记</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSqlSyntax(string $SqlSyntax) 设置<p>SQL脚本语法标记</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getClusterId() 获取<p>平台集群id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setClusterId(string $ClusterId) 设置<p>平台集群id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDefaultCatalogSource() 获取<p>默认 Catalog 的来源类型，用于区分默认 Catalog 属于哪一套 Catalog 体系，可选。长度上限 32。取值：METALAKE - TC Catalog（元数据湖 Catalog）；SETATS - Setats Catalog。空值/非法值时后端读取兜底为 METALAKE。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDefaultCatalogSource(string $DefaultCatalogSource) 设置<p>默认 Catalog 的来源类型，用于区分默认 Catalog 属于哪一套 Catalog 体系，可选。长度上限 32。取值：METALAKE - TC Catalog（元数据湖 Catalog）；SETATS - Setats Catalog。空值/非法值时后端读取兜底为 METALAKE。</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class QueryConfig extends AbstractModel
{
    /**
     * @var string <p>SQL脚本高级配置，base64</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AdvanceConfig;

    /**
     * @var string <p>SQL脚本默认catalog</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DefaultCatalog;

    /**
     * @var string <p>SQL脚本默认schema</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DefaultSchema;

    /**
     * @var string <p>SQL脚本额外参数，json字符串</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ExtraParams;

    /**
     * @var string <p>SQL脚本参数信息，json字符串</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Params;

    /**
     * @var string <p>SQL脚本绑定的资源组ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ResourceId;

    /**
     * @var string <p>SQL脚本语法标记</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SqlSyntax;

    /**
     * @var string <p>平台集群id</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ClusterId;

    /**
     * @var string <p>默认 Catalog 的来源类型，用于区分默认 Catalog 属于哪一套 Catalog 体系，可选。长度上限 32。取值：METALAKE - TC Catalog（元数据湖 Catalog）；SETATS - Setats Catalog。空值/非法值时后端读取兜底为 METALAKE。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DefaultCatalogSource;

    /**
     * @param string $AdvanceConfig <p>SQL脚本高级配置，base64</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DefaultCatalog <p>SQL脚本默认catalog</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DefaultSchema <p>SQL脚本默认schema</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ExtraParams <p>SQL脚本额外参数，json字符串</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Params <p>SQL脚本参数信息，json字符串</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ResourceId <p>SQL脚本绑定的资源组ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SqlSyntax <p>SQL脚本语法标记</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ClusterId <p>平台集群id</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DefaultCatalogSource <p>默认 Catalog 的来源类型，用于区分默认 Catalog 属于哪一套 Catalog 体系，可选。长度上限 32。取值：METALAKE - TC Catalog（元数据湖 Catalog）；SETATS - Setats Catalog。空值/非法值时后端读取兜底为 METALAKE。</p>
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
        if (array_key_exists("AdvanceConfig",$param) and $param["AdvanceConfig"] !== null) {
            $this->AdvanceConfig = $param["AdvanceConfig"];
        }

        if (array_key_exists("DefaultCatalog",$param) and $param["DefaultCatalog"] !== null) {
            $this->DefaultCatalog = $param["DefaultCatalog"];
        }

        if (array_key_exists("DefaultSchema",$param) and $param["DefaultSchema"] !== null) {
            $this->DefaultSchema = $param["DefaultSchema"];
        }

        if (array_key_exists("ExtraParams",$param) and $param["ExtraParams"] !== null) {
            $this->ExtraParams = $param["ExtraParams"];
        }

        if (array_key_exists("Params",$param) and $param["Params"] !== null) {
            $this->Params = $param["Params"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("SqlSyntax",$param) and $param["SqlSyntax"] !== null) {
            $this->SqlSyntax = $param["SqlSyntax"];
        }

        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("DefaultCatalogSource",$param) and $param["DefaultCatalogSource"] !== null) {
            $this->DefaultCatalogSource = $param["DefaultCatalogSource"];
        }
    }
}
