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
namespace TencentCloud\Mps\V20190612\Models;
use TencentCloud\Common\AbstractModel;

/**
 * AWS S3存储输入
 *
 * @method string getS3Bucket() 获取<p>S3 bucket。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setS3Bucket(string $S3Bucket) 设置<p>S3 bucket。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getS3Region() 获取<p>S3 bucket 对应的区域，目前支持：<br>us-east-1<br>eu-west-3</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setS3Region(string $S3Region) 设置<p>S3 bucket 对应的区域，目前支持：<br>us-east-1<br>eu-west-3</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getS3Object() 获取<p>S3 bucket 中的媒体资源路径。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setS3Object(string $S3Object) 设置<p>S3 bucket 中的媒体资源路径。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getS3SecretId() 获取<p>AWS 内网访问 媒体资源的密钥id。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setS3SecretId(string $S3SecretId) 设置<p>AWS 内网访问 媒体资源的密钥id。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getS3SecretKey() 获取<p>AWS 内网访问 媒体资源的密钥key。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setS3SecretKey(string $S3SecretKey) 设置<p>AWS 内网访问 媒体资源的密钥key。</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class S3InputInfo extends AbstractModel
{
    /**
     * @var string <p>S3 bucket。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $S3Bucket;

    /**
     * @var string <p>S3 bucket 对应的区域，目前支持：<br>us-east-1<br>eu-west-3</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $S3Region;

    /**
     * @var string <p>S3 bucket 中的媒体资源路径。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $S3Object;

    /**
     * @var string <p>AWS 内网访问 媒体资源的密钥id。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $S3SecretId;

    /**
     * @var string <p>AWS 内网访问 媒体资源的密钥key。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $S3SecretKey;

    /**
     * @param string $S3Bucket <p>S3 bucket。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $S3Region <p>S3 bucket 对应的区域，目前支持：<br>us-east-1<br>eu-west-3</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $S3Object <p>S3 bucket 中的媒体资源路径。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $S3SecretId <p>AWS 内网访问 媒体资源的密钥id。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $S3SecretKey <p>AWS 内网访问 媒体资源的密钥key。</p>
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
        if (array_key_exists("S3Bucket",$param) and $param["S3Bucket"] !== null) {
            $this->S3Bucket = $param["S3Bucket"];
        }

        if (array_key_exists("S3Region",$param) and $param["S3Region"] !== null) {
            $this->S3Region = $param["S3Region"];
        }

        if (array_key_exists("S3Object",$param) and $param["S3Object"] !== null) {
            $this->S3Object = $param["S3Object"];
        }

        if (array_key_exists("S3SecretId",$param) and $param["S3SecretId"] !== null) {
            $this->S3SecretId = $param["S3SecretId"];
        }

        if (array_key_exists("S3SecretKey",$param) and $param["S3SecretKey"] !== null) {
            $this->S3SecretKey = $param["S3SecretKey"];
        }
    }
}
