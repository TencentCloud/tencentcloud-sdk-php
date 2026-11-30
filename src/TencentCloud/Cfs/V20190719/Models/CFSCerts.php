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
namespace TencentCloud\Cfs\V20190719\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CFS文件系统访问凭证列表
 *
 * @method string getCertId() 获取<p>访问凭证ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCertId(string $CertId) 设置<p>访问凭证ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCertDesc() 获取<p>访问凭证描述</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCertDesc(string $CertDesc) 设置<p>访问凭证描述</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStatus() 获取<p>访问凭证状态:<br>Activating<br>Activated<br>Deactivating<br>Deactivated<br>Deleting<br>Deleted<br>Unknown</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStatus(string $Status) 设置<p>访问凭证状态:<br>Activating<br>Activated<br>Deactivating<br>Deactivated<br>Deleting<br>Deleted<br>Unknown</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getOperatorUin() 获取<p>访问凭证创建人</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOperatorUin(string $OperatorUin) 设置<p>访问凭证创建人</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCertHash() 获取<p>访问凭证Hash</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCertHash(string $CertHash) 设置<p>访问凭证Hash</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCreateTime() 获取<p>创建时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUpdateTime() 获取<p>更新时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUpdateTime(string $UpdateTime) 设置<p>更新时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getBindFileSystems() 获取<p>访问凭证绑定的文件系统列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBindFileSystems(array $BindFileSystems) 设置<p>访问凭证绑定的文件系统列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getType() 获取<p>访问凭证类型</p>
 * @method void setType(string $Type) 设置<p>访问凭证类型</p>
 */
class CFSCerts extends AbstractModel
{
    /**
     * @var string <p>访问凭证ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CertId;

    /**
     * @var string <p>访问凭证描述</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CertDesc;

    /**
     * @var string <p>访问凭证状态:<br>Activating<br>Activated<br>Deactivating<br>Deactivated<br>Deleting<br>Deleted<br>Unknown</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Status;

    /**
     * @var string <p>访问凭证创建人</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $OperatorUin;

    /**
     * @var string <p>访问凭证Hash</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CertHash;

    /**
     * @var string <p>创建时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CreateTime;

    /**
     * @var string <p>更新时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UpdateTime;

    /**
     * @var array <p>访问凭证绑定的文件系统列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BindFileSystems;

    /**
     * @var string <p>访问凭证类型</p>
     */
    public $Type;

    /**
     * @param string $CertId <p>访问凭证ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CertDesc <p>访问凭证描述</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Status <p>访问凭证状态:<br>Activating<br>Activated<br>Deactivating<br>Deactivated<br>Deleting<br>Deleted<br>Unknown</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $OperatorUin <p>访问凭证创建人</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CertHash <p>访问凭证Hash</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CreateTime <p>创建时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $UpdateTime <p>更新时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $BindFileSystems <p>访问凭证绑定的文件系统列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Type <p>访问凭证类型</p>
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
        if (array_key_exists("CertId",$param) and $param["CertId"] !== null) {
            $this->CertId = $param["CertId"];
        }

        if (array_key_exists("CertDesc",$param) and $param["CertDesc"] !== null) {
            $this->CertDesc = $param["CertDesc"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("OperatorUin",$param) and $param["OperatorUin"] !== null) {
            $this->OperatorUin = $param["OperatorUin"];
        }

        if (array_key_exists("CertHash",$param) and $param["CertHash"] !== null) {
            $this->CertHash = $param["CertHash"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("BindFileSystems",$param) and $param["BindFileSystems"] !== null) {
            $this->BindFileSystems = [];
            foreach ($param["BindFileSystems"] as $key => $value){
                $obj = new CFSCertBindFileSystems();
                $obj->deserialize($value);
                array_push($this->BindFileSystems, $obj);
            }
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }
    }
}
