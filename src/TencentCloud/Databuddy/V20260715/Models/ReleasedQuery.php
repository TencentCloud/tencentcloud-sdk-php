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
 * 已发布SQL脚本信息
 *
 * @method string getNodePath() 获取节点路径，用/分隔
 * @method void setNodePath(string $NodePath) 设置节点路径，用/分隔
 * @method QueryConfig getQueryConfig() 获取SQL脚本配置
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setQueryConfig(QueryConfig $QueryConfig) 设置SQL脚本配置
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getQueryId() 获取SQL脚本ID
 * @method void setQueryId(string $QueryId) 设置SQL脚本ID
 * @method string getQueryName() 获取SQL脚本名称
 * @method void setQueryName(string $QueryName) 设置SQL脚本名称
 * @method string getVersionId() 获取发布版本ID
 * @method void setVersionId(string $VersionId) 设置发布版本ID
 */
class ReleasedQuery extends AbstractModel
{
    /**
     * @var string 节点路径，用/分隔
     */
    public $NodePath;

    /**
     * @var QueryConfig SQL脚本配置
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $QueryConfig;

    /**
     * @var string SQL脚本ID
     */
    public $QueryId;

    /**
     * @var string SQL脚本名称
     */
    public $QueryName;

    /**
     * @var string 发布版本ID
     */
    public $VersionId;

    /**
     * @param string $NodePath 节点路径，用/分隔
     * @param QueryConfig $QueryConfig SQL脚本配置
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $QueryId SQL脚本ID
     * @param string $QueryName SQL脚本名称
     * @param string $VersionId 发布版本ID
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
        if (array_key_exists("NodePath",$param) and $param["NodePath"] !== null) {
            $this->NodePath = $param["NodePath"];
        }

        if (array_key_exists("QueryConfig",$param) and $param["QueryConfig"] !== null) {
            $this->QueryConfig = new QueryConfig();
            $this->QueryConfig->deserialize($param["QueryConfig"]);
        }

        if (array_key_exists("QueryId",$param) and $param["QueryId"] !== null) {
            $this->QueryId = $param["QueryId"];
        }

        if (array_key_exists("QueryName",$param) and $param["QueryName"] !== null) {
            $this->QueryName = $param["QueryName"];
        }

        if (array_key_exists("VersionId",$param) and $param["VersionId"] !== null) {
            $this->VersionId = $param["VersionId"];
        }
    }
}
