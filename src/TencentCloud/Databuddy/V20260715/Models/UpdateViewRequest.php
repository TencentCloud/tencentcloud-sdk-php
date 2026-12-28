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
 * UpdateView请求参数结构体
 *
 * @method string getCatalogName() 获取数据目录名称，必填
 * @method void setCatalogName(string $CatalogName) 设置数据目录名称，必填
 * @method string getSchemaName() 获取数据库名称，必填
 * @method void setSchemaName(string $SchemaName) 设置数据库名称，必填
 * @method string getViewName() 获取View名，必填
 * @method void setViewName(string $ViewName) 设置View名，必填
 * @method string getWorkspaceId() 获取调用时所在workspace唯一id，必填
 * @method void setWorkspaceId(string $WorkspaceId) 设置调用时所在workspace唯一id，必填
 * @method string getNewName() 获取新名称，可选，为空表示不修改名称
 * @method void setNewName(string $NewName) 设置新名称，可选，为空表示不修改名称
 * @method string getNewComment() 获取新描述，可选，为空表示不修改注释
 * @method void setNewComment(string $NewComment) 设置新描述，可选，为空表示不修改注释
 * @method string getConnectionId() 获取数据源连接ID，可选（融合版新增字段）
 * @method void setConnectionId(string $ConnectionId) 设置数据源连接ID，可选（融合版新增字段）
 * @method string getCatalogSource() 获取数据目录来源，可选（Setats 融合新增字段）；取值参考 CatalogSourceEnum：METALAKE / CONNECTION / SETATS；路由优先级：显式非空 CatalogSource > 非空 ConnectionId（视为 CONNECTION）> 默认 METALAKE；行为说明：METALAKE 下发 tcLake 引擎（支持改视图名+描述）；CONNECTION 外接直连数据源不支持修改视图，一律返回 CATALOG_SOURCE_NOT_SUPPORTED；SETATS 待支持。
 * @method void setCatalogSource(string $CatalogSource) 设置数据目录来源，可选（Setats 融合新增字段）；取值参考 CatalogSourceEnum：METALAKE / CONNECTION / SETATS；路由优先级：显式非空 CatalogSource > 非空 ConnectionId（视为 CONNECTION）> 默认 METALAKE；行为说明：METALAKE 下发 tcLake 引擎（支持改视图名+描述）；CONNECTION 外接直连数据源不支持修改视图，一律返回 CATALOG_SOURCE_NOT_SUPPORTED；SETATS 待支持。
 */
class UpdateViewRequest extends AbstractModel
{
    /**
     * @var string 数据目录名称，必填
     */
    public $CatalogName;

    /**
     * @var string 数据库名称，必填
     */
    public $SchemaName;

    /**
     * @var string View名，必填
     */
    public $ViewName;

    /**
     * @var string 调用时所在workspace唯一id，必填
     */
    public $WorkspaceId;

    /**
     * @var string 新名称，可选，为空表示不修改名称
     */
    public $NewName;

    /**
     * @var string 新描述，可选，为空表示不修改注释
     */
    public $NewComment;

    /**
     * @var string 数据源连接ID，可选（融合版新增字段）
     */
    public $ConnectionId;

    /**
     * @var string 数据目录来源，可选（Setats 融合新增字段）；取值参考 CatalogSourceEnum：METALAKE / CONNECTION / SETATS；路由优先级：显式非空 CatalogSource > 非空 ConnectionId（视为 CONNECTION）> 默认 METALAKE；行为说明：METALAKE 下发 tcLake 引擎（支持改视图名+描述）；CONNECTION 外接直连数据源不支持修改视图，一律返回 CATALOG_SOURCE_NOT_SUPPORTED；SETATS 待支持。
     */
    public $CatalogSource;

    /**
     * @param string $CatalogName 数据目录名称，必填
     * @param string $SchemaName 数据库名称，必填
     * @param string $ViewName View名，必填
     * @param string $WorkspaceId 调用时所在workspace唯一id，必填
     * @param string $NewName 新名称，可选，为空表示不修改名称
     * @param string $NewComment 新描述，可选，为空表示不修改注释
     * @param string $ConnectionId 数据源连接ID，可选（融合版新增字段）
     * @param string $CatalogSource 数据目录来源，可选（Setats 融合新增字段）；取值参考 CatalogSourceEnum：METALAKE / CONNECTION / SETATS；路由优先级：显式非空 CatalogSource > 非空 ConnectionId（视为 CONNECTION）> 默认 METALAKE；行为说明：METALAKE 下发 tcLake 引擎（支持改视图名+描述）；CONNECTION 外接直连数据源不支持修改视图，一律返回 CATALOG_SOURCE_NOT_SUPPORTED；SETATS 待支持。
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

        if (array_key_exists("NewName",$param) and $param["NewName"] !== null) {
            $this->NewName = $param["NewName"];
        }

        if (array_key_exists("NewComment",$param) and $param["NewComment"] !== null) {
            $this->NewComment = $param["NewComment"];
        }

        if (array_key_exists("ConnectionId",$param) and $param["ConnectionId"] !== null) {
            $this->ConnectionId = $param["ConnectionId"];
        }

        if (array_key_exists("CatalogSource",$param) and $param["CatalogSource"] !== null) {
            $this->CatalogSource = $param["CatalogSource"];
        }
    }
}
