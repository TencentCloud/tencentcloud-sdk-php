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
 * 分析空间权限信息（仅供 UI 展示，非鉴权依据）。由 ACL v2 实时计算并回填；权限服务异常时为 null，前端应按最小权限兜底。
 *
 * @method string getPermission() 获取粗粒度权限，取值：USE=使用权限，EDIT=编辑权限，MANAGE=管理权限
 * @method void setPermission(string $Permission) 设置粗粒度权限，取值：USE=使用权限，EDIT=编辑权限，MANAGE=管理权限
 * @method array getAuthList() 获取细粒度权限点列表（当前通常为空数组）
 * @method void setAuthList(array $AuthList) 设置细粒度权限点列表（当前通常为空数组）
 */
class AnalysisSpacePermissionInfo extends AbstractModel
{
    /**
     * @var string 粗粒度权限，取值：USE=使用权限，EDIT=编辑权限，MANAGE=管理权限
     */
    public $Permission;

    /**
     * @var array 细粒度权限点列表（当前通常为空数组）
     */
    public $AuthList;

    /**
     * @param string $Permission 粗粒度权限，取值：USE=使用权限，EDIT=编辑权限，MANAGE=管理权限
     * @param array $AuthList 细粒度权限点列表（当前通常为空数组）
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
        if (array_key_exists("Permission",$param) and $param["Permission"] !== null) {
            $this->Permission = $param["Permission"];
        }

        if (array_key_exists("AuthList",$param) and $param["AuthList"] !== null) {
            $this->AuthList = $param["AuthList"];
        }
    }
}
