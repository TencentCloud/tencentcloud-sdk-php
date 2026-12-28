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
 * GetView请求参数结构体
 *
 * @method string getCatalogName() 获取<p>数据目录名</p>
 * @method void setCatalogName(string $CatalogName) 设置<p>数据目录名</p>
 * @method string getSchemaName() 获取<p>数据库名</p>
 * @method void setSchemaName(string $SchemaName) 设置<p>数据库名</p>
 * @method string getViewName() 获取<p>View名称</p>
 * @method void setViewName(string $ViewName) 设置<p>View名称</p>
 * @method string getWorkspaceId() 获取<p>调用时所在workspace唯一id</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>调用时所在workspace唯一id</p>
 * @method FetchOption getFetchOption() 获取<p>数据获取选项，可选，控制是否返回权限信息及按权限过滤</p>
 * @method void setFetchOption(FetchOption $FetchOption) 设置<p>数据获取选项，可选，控制是否返回权限信息及按权限过滤</p>
 * @method string getConnectionId() 获取数据源连接ID，可选（融合版新增字段）；非空 → 走分析版路径（CONNECTION），从直连数据源实时查询 view 详情；空 / 缺省 → 由 CatalogSource 决定路由，未传 CatalogSource 时默认走专业版 TCLake（METALAKE）路径
 * @method void setConnectionId(string $ConnectionId) 设置数据源连接ID，可选（融合版新增字段）；非空 → 走分析版路径（CONNECTION），从直连数据源实时查询 view 详情；空 / 缺省 → 由 CatalogSource 决定路由，未传 CatalogSource 时默认走专业版 TCLake（METALAKE）路径
 * @method string getCatalogSource() 获取数据目录来源，可选（Setats 融合新增字段）；取值参考 CatalogSourceEnum：METALAKE / CONNECTION / SETATS；路由优先级：显式非空 CatalogSource > 非空 ConnectionId（视为 CONNECTION）> 默认 METALAKE；说明：CatalogSource 非空时，ConnectionId 将被忽略，仅当 CatalogSource 为空且 ConnectionId 非空时才按 CONNECTION 兜底路由。
 * @method void setCatalogSource(string $CatalogSource) 设置数据目录来源，可选（Setats 融合新增字段）；取值参考 CatalogSourceEnum：METALAKE / CONNECTION / SETATS；路由优先级：显式非空 CatalogSource > 非空 ConnectionId（视为 CONNECTION）> 默认 METALAKE；说明：CatalogSource 非空时，ConnectionId 将被忽略，仅当 CatalogSource 为空且 ConnectionId 非空时才按 CONNECTION 兜底路由。
 */
class GetViewRequest extends AbstractModel
{
    /**
     * @var string <p>数据目录名</p>
     */
    public $CatalogName;

    /**
     * @var string <p>数据库名</p>
     */
    public $SchemaName;

    /**
     * @var string <p>View名称</p>
     */
    public $ViewName;

    /**
     * @var string <p>调用时所在workspace唯一id</p>
     */
    public $WorkspaceId;

    /**
     * @var FetchOption <p>数据获取选项，可选，控制是否返回权限信息及按权限过滤</p>
     */
    public $FetchOption;

    /**
     * @var string 数据源连接ID，可选（融合版新增字段）；非空 → 走分析版路径（CONNECTION），从直连数据源实时查询 view 详情；空 / 缺省 → 由 CatalogSource 决定路由，未传 CatalogSource 时默认走专业版 TCLake（METALAKE）路径
     */
    public $ConnectionId;

    /**
     * @var string 数据目录来源，可选（Setats 融合新增字段）；取值参考 CatalogSourceEnum：METALAKE / CONNECTION / SETATS；路由优先级：显式非空 CatalogSource > 非空 ConnectionId（视为 CONNECTION）> 默认 METALAKE；说明：CatalogSource 非空时，ConnectionId 将被忽略，仅当 CatalogSource 为空且 ConnectionId 非空时才按 CONNECTION 兜底路由。
     */
    public $CatalogSource;

    /**
     * @param string $CatalogName <p>数据目录名</p>
     * @param string $SchemaName <p>数据库名</p>
     * @param string $ViewName <p>View名称</p>
     * @param string $WorkspaceId <p>调用时所在workspace唯一id</p>
     * @param FetchOption $FetchOption <p>数据获取选项，可选，控制是否返回权限信息及按权限过滤</p>
     * @param string $ConnectionId 数据源连接ID，可选（融合版新增字段）；非空 → 走分析版路径（CONNECTION），从直连数据源实时查询 view 详情；空 / 缺省 → 由 CatalogSource 决定路由，未传 CatalogSource 时默认走专业版 TCLake（METALAKE）路径
     * @param string $CatalogSource 数据目录来源，可选（Setats 融合新增字段）；取值参考 CatalogSourceEnum：METALAKE / CONNECTION / SETATS；路由优先级：显式非空 CatalogSource > 非空 ConnectionId（视为 CONNECTION）> 默认 METALAKE；说明：CatalogSource 非空时，ConnectionId 将被忽略，仅当 CatalogSource 为空且 ConnectionId 非空时才按 CONNECTION 兜底路由。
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
        if (array_key_exists("CatalogName",$param) and $param["CatalogName"] !== null) {
            $this->CatalogName = $param["CatalogName"];
        }

        if (array_key_exists("SchemaName",$param) and $param["SchemaName"] !== null) {
            $this->SchemaName = $param["SchemaName"];
        }

        if (array_key_exists("ViewName",$param) and $param["ViewName"] !== null) {
            $this->ViewName = $param["ViewName"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("FetchOption",$param) and $param["FetchOption"] !== null) {
            $this->FetchOption = new FetchOption();
            $this->FetchOption->deserialize($param["FetchOption"]);
        }

        if (array_key_exists("ConnectionId",$param) and $param["ConnectionId"] !== null) {
            $this->ConnectionId = $param["ConnectionId"];
        }

        if (array_key_exists("CatalogSource",$param) and $param["CatalogSource"] !== null) {
            $this->CatalogSource = $param["CatalogSource"];
        }
    }
}
