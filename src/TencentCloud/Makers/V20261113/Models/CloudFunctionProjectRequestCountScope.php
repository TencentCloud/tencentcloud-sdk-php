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
 * 按项目聚合云函数与 Agent 请求数查询作用域
 *
 * @method string getAppId() 获取<p>账号 AppId</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAppId(string $AppId) 设置<p>账号 AppId</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getZoneId() 获取<p>站点 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setZoneId(string $ZoneId) 设置<p>站点 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getProjectType() 获取<p>项目类型：cloud_function 或 agent</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProjectType(string $ProjectType) 设置<p>项目类型：cloud_function 或 agent</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class CloudFunctionProjectRequestCountScope extends AbstractModel
{
    /**
     * @var string <p>账号 AppId</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AppId;

    /**
     * @var string <p>站点 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ZoneId;

    /**
     * @var string <p>项目类型：cloud_function 或 agent</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ProjectType;

    /**
     * @param string $AppId <p>账号 AppId</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ZoneId <p>站点 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ProjectType <p>项目类型：cloud_function 或 agent</p>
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
        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("ProjectType",$param) and $param["ProjectType"] !== null) {
            $this->ProjectType = $param["ProjectType"];
        }
    }
}
