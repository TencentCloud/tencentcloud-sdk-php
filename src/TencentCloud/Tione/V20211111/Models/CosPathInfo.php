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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * cos的路径信息
 *
 * @method string getBucket() 获取<p>存储桶</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBucket(string $Bucket) 设置<p>存储桶</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRegion() 获取<p>所在地域</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRegion(string $Region) 设置<p>所在地域</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getPaths() 获取<p>路径列表，目前只支持单个</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPaths(array $Paths) 设置<p>路径列表，目前只支持单个</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getMountParams() 获取<p>COSFS 自定义挂载参数，用于覆盖 cosfs2 默认配置。</p>
 * @method void setMountParams(string $MountParams) 设置<p>COSFS 自定义挂载参数，用于覆盖 cosfs2 默认配置。</p>
 * @method string getZone() 获取<p>COS 高性能桶（Rapid Bucket）所在可用区</p>
 * @method void setZone(string $Zone) 设置<p>COS 高性能桶（Rapid Bucket）所在可用区</p>
 * @method string getVpcId() 获取<p>COS 高性能桶所在私有网络 ID</p>
 * @method void setVpcId(string $VpcId) 设置<p>COS 高性能桶所在私有网络 ID</p>
 * @method string getSubnetId() 获取<p>COS 高性能桶所在子网 ID</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>COS 高性能桶所在子网 ID</p>
 */
class CosPathInfo extends AbstractModel
{
    /**
     * @var string <p>存储桶</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Bucket;

    /**
     * @var string <p>所在地域</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Region;

    /**
     * @var array <p>路径列表，目前只支持单个</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Paths;

    /**
     * @var string <p>COSFS 自定义挂载参数，用于覆盖 cosfs2 默认配置。</p>
     */
    public $MountParams;

    /**
     * @var string <p>COS 高性能桶（Rapid Bucket）所在可用区</p>
     */
    public $Zone;

    /**
     * @var string <p>COS 高性能桶所在私有网络 ID</p>
     */
    public $VpcId;

    /**
     * @var string <p>COS 高性能桶所在子网 ID</p>
     */
    public $SubnetId;

    /**
     * @param string $Bucket <p>存储桶</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Region <p>所在地域</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Paths <p>路径列表，目前只支持单个</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $MountParams <p>COSFS 自定义挂载参数，用于覆盖 cosfs2 默认配置。</p>
     * @param string $Zone <p>COS 高性能桶（Rapid Bucket）所在可用区</p>
     * @param string $VpcId <p>COS 高性能桶所在私有网络 ID</p>
     * @param string $SubnetId <p>COS 高性能桶所在子网 ID</p>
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
        if (array_key_exists("Bucket",$param) and $param["Bucket"] !== null) {
            $this->Bucket = $param["Bucket"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("Paths",$param) and $param["Paths"] !== null) {
            $this->Paths = $param["Paths"];
        }

        if (array_key_exists("MountParams",$param) and $param["MountParams"] !== null) {
            $this->MountParams = $param["MountParams"];
        }

        if (array_key_exists("Zone",$param) and $param["Zone"] !== null) {
            $this->Zone = $param["Zone"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }
    }
}
