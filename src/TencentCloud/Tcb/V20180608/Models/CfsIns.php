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
namespace TencentCloud\Tcb\V20180608\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 同[CfsInsInfo](https://document.capi.woa.com/document/product/583/17244#CfsInsInfo)
 *
 * @method string getCfsId() 获取<p>文件系统ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCfsId(string $CfsId) 设置<p>文件系统ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getMountInsId() 获取<p>mount id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMountInsId(string $MountInsId) 设置<p>mount id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLocalMountDir() 获取<p>本地mount路径</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLocalMountDir(string $LocalMountDir) 设置<p>本地mount路径</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRemoteMountDir() 获取<p>远程mount地址</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRemoteMountDir(string $RemoteMountDir) 设置<p>远程mount地址</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUserId() 获取<p>用户id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUserId(string $UserId) 设置<p>用户id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUserGroupId() 获取<p>用户组id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUserGroupId(string $UserGroupId) 设置<p>用户组id</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class CfsIns extends AbstractModel
{
    /**
     * @var string <p>文件系统ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CfsId;

    /**
     * @var string <p>mount id</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MountInsId;

    /**
     * @var string <p>本地mount路径</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LocalMountDir;

    /**
     * @var string <p>远程mount地址</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RemoteMountDir;

    /**
     * @var string <p>用户id</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UserId;

    /**
     * @var string <p>用户组id</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UserGroupId;

    /**
     * @param string $CfsId <p>文件系统ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $MountInsId <p>mount id</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $LocalMountDir <p>本地mount路径</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $RemoteMountDir <p>远程mount地址</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $UserId <p>用户id</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $UserGroupId <p>用户组id</p>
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
        if (array_key_exists("CfsId",$param) and $param["CfsId"] !== null) {
            $this->CfsId = $param["CfsId"];
        }

        if (array_key_exists("MountInsId",$param) and $param["MountInsId"] !== null) {
            $this->MountInsId = $param["MountInsId"];
        }

        if (array_key_exists("LocalMountDir",$param) and $param["LocalMountDir"] !== null) {
            $this->LocalMountDir = $param["LocalMountDir"];
        }

        if (array_key_exists("RemoteMountDir",$param) and $param["RemoteMountDir"] !== null) {
            $this->RemoteMountDir = $param["RemoteMountDir"];
        }

        if (array_key_exists("UserId",$param) and $param["UserId"] !== null) {
            $this->UserId = $param["UserId"];
        }

        if (array_key_exists("UserGroupId",$param) and $param["UserGroupId"] !== null) {
            $this->UserGroupId = $param["UserGroupId"];
        }
    }
}
