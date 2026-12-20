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
namespace TencentCloud\Wedata\V20210820\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 恢复文件结果
 *
 * @method string getItemId() 获取文件/文件夹ID
 * @method void setItemId(string $ItemId) 设置文件/文件夹ID
 * @method boolean getSuccess() 获取是否恢复成功
 * @method void setSuccess(boolean $Success) 设置是否恢复成功
 * @method boolean getParentExist() 获取父文件夹是否存在
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setParentExist(boolean $ParentExist) 设置父文件夹是否存在
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getHasPermission() 获取是否有权限修改父目录
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setHasPermission(boolean $HasPermission) 设置是否有权限修改父目录
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getNameUnique() 获取文件名是否唯一
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNameUnique(boolean $NameUnique) 设置文件名是否唯一
注意：此字段可能返回 null，表示取不到有效值。
 */
class RestoreFileDto extends AbstractModel
{
    /**
     * @var string 文件/文件夹ID
     */
    public $ItemId;

    /**
     * @var boolean 是否恢复成功
     */
    public $Success;

    /**
     * @var boolean 父文件夹是否存在
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ParentExist;

    /**
     * @var boolean 是否有权限修改父目录
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $HasPermission;

    /**
     * @var boolean 文件名是否唯一
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NameUnique;

    /**
     * @param string $ItemId 文件/文件夹ID
     * @param boolean $Success 是否恢复成功
     * @param boolean $ParentExist 父文件夹是否存在
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $HasPermission 是否有权限修改父目录
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $NameUnique 文件名是否唯一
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
        if (array_key_exists("ItemId",$param) and $param["ItemId"] !== null) {
            $this->ItemId = $param["ItemId"];
        }

        if (array_key_exists("Success",$param) and $param["Success"] !== null) {
            $this->Success = $param["Success"];
        }

        if (array_key_exists("ParentExist",$param) and $param["ParentExist"] !== null) {
            $this->ParentExist = $param["ParentExist"];
        }

        if (array_key_exists("HasPermission",$param) and $param["HasPermission"] !== null) {
            $this->HasPermission = $param["HasPermission"];
        }

        if (array_key_exists("NameUnique",$param) and $param["NameUnique"] !== null) {
            $this->NameUnique = $param["NameUnique"];
        }
    }
}
